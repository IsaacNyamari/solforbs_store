<?php

namespace App\Services\Exports;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Every dataset admins can download, described once and rendered as PDF or Excel.
 */
class ExportCatalog
{
    /**
     * @var array<string, array{label: string, description: string, dated: bool}>
     */
    public const DATASETS = [
        'price-list' => ['label' => 'Master price list', 'description' => 'All products on sale with their prices, grouped by category, on your letterhead.', 'dated' => false],
        'products' => ['label' => 'Products & inventory', 'description' => 'Every product with SKU, category, brand, prices, stock and status.', 'dated' => false],
        'categories' => ['label' => 'Categories', 'description' => 'Categories with their parent and number of products.', 'dated' => false],
        'brands' => ['label' => 'Brands', 'description' => 'Brands with their number of products.', 'dated' => false],
        'orders' => ['label' => 'Paid orders', 'description' => 'Paid orders in the date range with customer and totals.', 'dated' => true],
        'customers' => ['label' => 'Customers', 'description' => 'Registered customers with their paid orders and total spent.', 'dated' => false],
        'analytics' => ['label' => 'Sales analytics', 'description' => 'Revenue, orders, daily sales and best sellers for the date range.', 'dated' => true],
    ];

    /**
     * @param  array<string, mixed>  $options  from / to dates (Y-m-d) for dated datasets
     * @param  bool  $compact  Fewer columns for wide datasets, used for PDF where page width and memory are limited.
     */
    public function build(string $dataset, array $options = [], bool $compact = false): ExportDocument
    {
        return match ($dataset) {
            'price-list' => $this->priceList(),
            'products' => $this->products($compact),
            'categories' => $this->categories(),
            'brands' => $this->brands(),
            'orders' => $this->orders(...$this->range($options)),
            'customers' => $this->customers(),
            'analytics' => $this->analytics(...$this->range($options)),
            default => throw new InvalidArgumentException("Unknown export [{$dataset}]."),
        };
    }

    /**
     * @param  array<string, mixed>  $options  from / to dates (Y-m-d) for dated datasets
     * @return array{0: CarbonInterface, 1: CarbonInterface}
     */
    public function range(array $options): array
    {
        $from = is_string($options['from'] ?? null) ? Carbon::parse($options['from'])->startOfDay() : now()->subDays(29)->startOfDay();
        $to = is_string($options['to'] ?? null) ? Carbon::parse($options['to'])->endOfDay() : now()->endOfDay();

        return $from->greaterThan($to) ? [$to->copy()->startOfDay(), $from->copy()->endOfDay()] : [$from, $to];
    }

    protected function priceList(): ExportDocument
    {
        $count = Product::query()->active()->count();

        $rows = function (): \Generator {
            $current = null;

            $products = Product::query()->active()
                ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                ->orderByRaw('categories.name IS NULL, categories.name')
                ->orderBy('products.name')
                ->select(['products.name', 'products.price', 'categories.name as category_name', 'brands.name as brand_name'])
                ->toBase()
                ->cursor();

            foreach ($products as $product) {
                $category = $product->category_name ?? 'Other products';

                if ($category !== $current) {
                    $current = $category;

                    yield ['_section' => $category];
                }

                yield [$product->name, $product->brand_name, (float) $product->price];
            }
        };

        return new ExportDocument(
            title: 'Price List',
            tables: [new ExportTable(
                columns: [
                    ['label' => 'Product', 'width' => 80],
                    ['label' => 'Brand', 'width' => 20],
                    ['label' => 'Price (KES)', 'type' => 'money', 'width' => 18],
                ],
                rows: $rows,
                footnote: number_format($count).' products. Prices in KES, subject to availability.',
            )],
            fileName: 'price-list',
            subtitle: 'Prices in KES · Online orders, delivered to you',
            showPayment: true,
        );
    }

    protected function products(bool $compact): ExportDocument
    {
        $columns = [
            'id' => ['label' => 'ID', 'type' => 'int', 'width' => 8],
            'name' => ['label' => 'Product', 'width' => 60],
            'sku' => ['label' => 'SKU', 'width' => 16],
            'category' => ['label' => 'Category', 'width' => 24],
            'brand' => ['label' => 'Brand', 'width' => 16],
            'price' => ['label' => 'Price (KES)', 'type' => 'money', 'width' => 14],
            'regular_price' => ['label' => 'Regular (KES)', 'type' => 'money', 'width' => 14],
            'stock' => ['label' => 'Stock', 'type' => 'int', 'width' => 9],
            'status' => ['label' => 'Status', 'width' => 10],
            'featured' => ['label' => 'Featured', 'width' => 10],
            'views' => ['label' => 'Views', 'type' => 'int', 'width' => 10],
        ];

        if ($compact) {
            $columns = array_intersect_key($columns, array_flip(['name', 'category', 'brand', 'price', 'stock', 'status']));
        }

        $keys = array_keys($columns);

        $rows = function () use ($keys): \Generator {
            $products = Product::query()
                ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                ->orderBy('products.name')
                ->select(['products.id', 'products.name', 'products.sku', 'products.price', 'products.regular_price', 'products.stock_quantity', 'products.is_active', 'products.is_featured', 'products.views', 'categories.name as category_name', 'brands.name as brand_name'])
                ->toBase()
                ->cursor();

            foreach ($products as $product) {
                $values = [
                    'id' => (int) $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'category' => $product->category_name,
                    'brand' => $product->brand_name,
                    'price' => (float) $product->price,
                    'regular_price' => $product->regular_price !== null ? (float) $product->regular_price : null,
                    'stock' => (int) $product->stock_quantity,
                    'status' => $product->is_active ? 'Active' : 'Hidden',
                    'featured' => $product->is_featured ? 'Yes' : 'No',
                    'views' => (int) $product->views,
                ];

                yield array_map(fn (string $key) => $values[$key], $keys);
            }
        };

        return new ExportDocument(
            title: 'Products & Inventory',
            tables: [new ExportTable(
                columns: array_values($columns),
                rows: $rows,
                footnote: number_format(Product::query()->count()).' products.'.($compact ? ' The Excel version also has SKU, regular price, featured and views.' : ''),
            )],
            fileName: 'products',
            landscape: ! $compact,
        );
    }

    protected function categories(): ExportDocument
    {
        $rows = function (): \Generator {
            $categories = Category::query()
                ->with('parent:id,name')
                ->withCount(['products', 'products as active_products_count' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')
                ->get();

            foreach ($categories as $category) {
                yield [$category->name, $category->parent?->name, (int) $category->getAttribute('active_products_count'), (int) $category->products_count, $category->slug];
            }
        };

        return new ExportDocument(
            title: 'Categories',
            tables: [new ExportTable(
                columns: [
                    ['label' => 'Category', 'width' => 40],
                    ['label' => 'Parent', 'width' => 30],
                    ['label' => 'Active products', 'type' => 'int', 'width' => 16],
                    ['label' => 'All products', 'type' => 'int', 'width' => 14],
                    ['label' => 'Slug', 'width' => 36],
                ],
                rows: $rows,
                footnote: number_format(Category::query()->count()).' categories.',
            )],
            fileName: 'categories',
        );
    }

    protected function brands(): ExportDocument
    {
        $rows = function (): \Generator {
            $brands = Brand::query()
                ->withCount(['products', 'products as active_products_count' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')
                ->get();

            foreach ($brands as $brand) {
                yield [$brand->name, (int) $brand->getAttribute('active_products_count'), (int) $brand->products_count, $brand->slug];
            }
        };

        return new ExportDocument(
            title: 'Brands',
            tables: [new ExportTable(
                columns: [
                    ['label' => 'Brand', 'width' => 36],
                    ['label' => 'Active products', 'type' => 'int', 'width' => 16],
                    ['label' => 'All products', 'type' => 'int', 'width' => 14],
                    ['label' => 'Slug', 'width' => 30],
                ],
                rows: $rows,
                footnote: number_format(Brand::query()->count()).' brands.',
            )],
            fileName: 'brands',
        );
    }

    protected function orders(CarbonInterface $from, CarbonInterface $to): ExportDocument
    {
        $query = fn () => Order::query()->paid()->whereBetween('paid_at', [$from, $to]);

        $rows = function () use ($query): \Generator {
            foreach ($query()->withCount('items')->orderBy('paid_at')->lazyById(500) as $order) {
                yield [
                    $order->order_number,
                    $order->paid_at !== null ? Carbon::parse($order->paid_at)->format('d M Y H:i') : null,
                    $order->customer_name,
                    $order->customer_phone,
                    $order->customer_email,
                    (int) $order->items_count,
                    (float) $order->subtotal,
                    (float) $order->shipping_fee,
                    (float) $order->total,
                    Str::headline((string) $order->status),
                ];
            }
        };

        $total = (float) $query()->sum('total');

        return new ExportDocument(
            title: 'Paid Orders',
            tables: [new ExportTable(
                columns: [
                    ['label' => 'Order #', 'width' => 18],
                    ['label' => 'Paid on', 'width' => 17],
                    ['label' => 'Customer', 'width' => 24],
                    ['label' => 'Phone', 'width' => 15],
                    ['label' => 'Email', 'width' => 28],
                    ['label' => 'Items', 'type' => 'int', 'width' => 8],
                    ['label' => 'Subtotal (KES)', 'type' => 'money', 'width' => 15],
                    ['label' => 'Delivery fee (KES)', 'type' => 'money', 'width' => 17],
                    ['label' => 'Total (KES)', 'type' => 'money', 'width' => 15],
                    ['label' => 'Status', 'width' => 12],
                ],
                rows: $rows,
                footnote: number_format($query()->count()).' paid orders, KES '.number_format($total, 2).' in total.',
            )],
            fileName: 'orders-'.$from->format('Ymd').'-'.$to->format('Ymd'),
            subtitle: $this->periodLabel($from, $to),
            landscape: true,
        );
    }

    protected function customers(): ExportDocument
    {
        $rows = function (): \Generator {
            $customers = User::query()
                ->where('role', 'customer')
                ->withCount(['orders as paid_orders_count' => fn ($query) => $query->where('payment_status', 'paid')])
                ->withSum(['orders as paid_total' => fn ($query) => $query->where('payment_status', 'paid')], 'total')
                ->orderBy('name')
                ->lazyById(500);

            foreach ($customers as $customer) {
                yield [$customer->name, $customer->email, $customer->created_at?->format('d M Y'), (int) $customer->getAttribute('paid_orders_count'), (float) ($customer->getAttribute('paid_total') ?? 0)];
            }
        };

        return new ExportDocument(
            title: 'Customers',
            tables: [new ExportTable(
                columns: [
                    ['label' => 'Name', 'width' => 28],
                    ['label' => 'Email', 'width' => 34],
                    ['label' => 'Joined', 'width' => 14],
                    ['label' => 'Paid orders', 'type' => 'int', 'width' => 12],
                    ['label' => 'Total spent (KES)', 'type' => 'money', 'width' => 18],
                ],
                rows: $rows,
                footnote: number_format(User::query()->where('role', 'customer')->count()).' customers.',
            )],
            fileName: 'customers',
        );
    }

    protected function analytics(CarbonInterface $from, CarbonInterface $to): ExportDocument
    {
        $paid = fn () => Order::query()->paid()->whereBetween('paid_at', [$from, $to]);
        $revenue = (float) $paid()->sum('total');
        $orders = $paid()->count();
        $newCustomers = User::query()->where('role', 'customer')->whereBetween('created_at', [$from, $to])->count();

        $daily = $paid()->selectRaw('DATE(paid_at) as day, COUNT(*) as orders, SUM(total) as revenue')->groupBy('day')->get()->keyBy('day');

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.paid_at', [$from, $to])
            ->groupBy('order_items.product_name')
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as quantity, SUM(order_items.subtotal) as revenue')
            ->orderByDesc('revenue')
            ->limit(20)
            ->get();

        $statuses = $paid()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return new ExportDocument(
            title: 'Sales Analytics',
            tables: [
                new ExportTable(
                    columns: [['label' => 'Metric', 'width' => 30], ['label' => 'Value', 'width' => 20]],
                    rows: fn () => [
                        ['Revenue (KES)', number_format($revenue, 2)],
                        ['Paid orders', number_format($orders)],
                        ['Average order (KES)', number_format($orders > 0 ? $revenue / $orders : 0, 2)],
                        ['New customers', number_format($newCustomers)],
                    ],
                    heading: 'Summary',
                ),
                new ExportTable(
                    columns: [['label' => 'Date', 'width' => 16], ['label' => 'Orders', 'type' => 'int', 'width' => 10], ['label' => 'Revenue (KES)', 'type' => 'money', 'width' => 16]],
                    rows: function () use ($from, $to, $daily): \Generator {
                        foreach ($from->toPeriod($to->copy()->startOfDay(), '1 day') as $date) {
                            $day = $daily->get($date->toDateString());

                            yield [$date->format('D d M Y'), (int) ($day->orders ?? 0), (float) ($day->revenue ?? 0)];
                        }
                    },
                    heading: 'Daily sales',
                ),
                new ExportTable(
                    columns: [['label' => 'Product', 'width' => 60], ['label' => 'Units sold', 'type' => 'int', 'width' => 12], ['label' => 'Revenue (KES)', 'type' => 'money', 'width' => 16]],
                    rows: fn () => $topProducts->map(fn (object $row) => [(string) $row->product_name, (int) $row->quantity, (float) $row->revenue])->all(),
                    heading: 'Best sellers',
                    footnote: $topProducts->isEmpty() ? 'No sales in this period.' : null,
                ),
                new ExportTable(
                    columns: [['label' => 'Fulfilment status', 'width' => 24], ['label' => 'Orders', 'type' => 'int', 'width' => 10]],
                    rows: fn () => $statuses->map(fn ($total, $status) => [Str::headline((string) $status), (int) $total])->values()->all(),
                    heading: 'Orders by status',
                ),
            ],
            fileName: 'analytics-'.$from->format('Ymd').'-'.$to->format('Ymd'),
            subtitle: $this->periodLabel($from, $to),
        );
    }

    protected function periodLabel(CarbonInterface $from, CarbonInterface $to): string
    {
        return $from->format('d M Y').' to '.$to->format('d M Y');
    }
}
