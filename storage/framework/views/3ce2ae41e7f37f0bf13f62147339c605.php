
<?php
    $logo = $letterhead['logo_path'] ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($letterhead['logo_path'])) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo e($document->title); ?></title>
    <style>
        @page { margin: 34px 38px 46px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #27272a; margin: 0; }
        .letterhead { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .letterhead td { vertical-align: top; padding: 0; }
        .logo { max-height: 74px; max-width: 220px; }
        .store-name { font-size: 20px; font-weight: bold; color: #0f766e; }
        .tagline { margin-top: 4px; font-size: 9px; font-style: italic; color: #0f766e; }
        .contact { float: right; border-collapse: collapse; }
        .contact td { padding: 1px 0 1px 10px; font-size: 9px; color: #3f3f46; }
        .contact td.label { font-weight: bold; color: #0f766e; }
        .title-bar { background: #0f766e; color: #fff; text-align: center; font-size: 13px; font-weight: bold; padding: 8px 10px; }
        .meta { width: 100%; border-collapse: collapse; color: #71717a; font-size: 8.5px; }
        .meta td { padding: 4px 0; }
        .rule { border-top: 2px solid #0f766e; border-bottom: 1px solid #99f6e4; height: 2px; margin-bottom: 12px; }
        h2 { font-size: 11px; color: #0f766e; margin: 14px 0 6px; text-transform: uppercase; letter-spacing: .4px; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th { background: #f4f4f5; font-size: 8.5px; text-transform: uppercase; text-align: left; padding: 7px 6px; color: #27272a; border-bottom: 1px solid #e4e4e7; }
        table.data td { padding: 4px 6px; border-bottom: 1px solid #f0f0f2; overflow: hidden; word-wrap: break-word; }
        table.data tr { page-break-inside: avoid; }
        table.data .num { text-align: right; white-space: nowrap; }
        .section { background: #f0fdfa; color: #115e59; font-weight: bold; font-size: 10px; padding: 6px; margin-top: 10px; border-left: 3px solid #0f766e; page-break-after: avoid; }
        .footnote { margin-top: 10px; color: #3f3f46; }
        .pay { margin-top: 16px; border: 1.5px solid #0f766e; padding: 12px 14px; page-break-inside: avoid; }
        .pay h3 { margin: 0 0 6px; font-size: 11px; color: #0f766e; }
        .pay p { margin: 0; line-height: 1.6; }
        .footer { position: fixed; bottom: -30px; left: 0; right: 0; text-align: center; font-size: 8px; color: #a1a1aa; }
        <?php $__currentLoopData = $document->tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tableIndex => $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $totalWidth = array_sum(array_map(fn ($column) => $column['width'] ?? 15, $table->columns));
            ?>
            <?php $__currentLoopData = $table->columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                .t<?php echo e($tableIndex); ?>c<?php echo e($index); ?> { width: <?php echo e(round(($column['width'] ?? 15) / $totalWidth * 100, 2)); ?>%; }
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </style>
</head>
<body>
    <div class="footer">
        <?php echo e($letterhead['name']); ?> &middot; <?php echo e($document->title); ?> &middot; printed <?php echo e($printedAt->format('d M Y, H:i')); ?>

    </div>

    <table class="letterhead">
        <tr>
            <td style="width: 55%;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logo): ?>
                    <img src="<?php echo e($logo); ?>" class="logo" alt="">
                <?php else: ?>
                    <div class="store-name"><?php echo e($letterhead['name']); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($letterhead['tagline']): ?>
                    <div class="tagline"><?php echo e($letterhead['tagline']); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td>
                <table class="contact">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($letterhead['address']): ?>
                        <tr><td class="label">Address</td><td><?php echo e($letterhead['address']); ?></td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($letterhead['phone']): ?>
                        <tr><td class="label">Tel</td><td><?php echo e($letterhead['phone']); ?></td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($letterhead['email']): ?>
                        <tr><td class="label">Email</td><td><?php echo e($letterhead['email']); ?></td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr><td class="label">Web</td><td><?php echo e($letterhead['website']); ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="title-bar"><?php echo e($letterhead['name']); ?> - <?php echo e($document->title); ?></div>
    <table class="meta">
        <tr>
            <td><?php echo e($document->subtitle); ?></td>
            <td style="text-align: right;"><?php echo e($printedAt->format('d M Y')); ?></td>
        </tr>
    </table>
    <div class="rule"></div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $document->tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tableIndex => $table): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($table->heading): ?>
            <h2><?php echo e($table->heading); ?></h2>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php
            $chunkSize = 80;
            $inTable = false;
            $rowsInTable = 0;
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $table->rows(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Services\Exports\ExportTable::isSection($row) || ! $inTable || $rowsInTable >= $chunkSize): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inTable): ?>
                    </tbody></table>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Services\Exports\ExportTable::isSection($row)): ?>
                    <div class="section"><?php echo e($row['_section']); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <table class="data">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Services\Exports\ExportTable::isSection($row) || ! $inTable): ?>
                        <tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $table->columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <th class="t<?php echo e($tableIndex); ?>c<?php echo e($index); ?> <?php echo e($table->isNumeric($index) ? 'num' : ''); ?>"><?php echo e($column['label']); ?></th>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tbody>
                <?php
                    $inTable = true;
                    $rowsInTable = 0;
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Services\Exports\ExportTable::isSection($row)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php continue; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $table->columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <td class="t<?php echo e($tableIndex); ?>c<?php echo e($index); ?> <?php echo e($table->isNumeric($index) ? 'num' : ''); ?>"><?php echo e($table->display($index, $row[$index] ?? null)); ?></td>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tr>
            <?php
                $rowsInTable++;
            ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inTable): ?>
            </tbody></table>
        <?php else: ?>
            <p class="footnote">No records.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($table->footnote): ?>
            <p class="footnote"><?php echo e($table->footnote); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($document->showPayment): ?>
        <div class="pay">
            <h3>HOW TO PAY</h3>
            <p><?php echo nl2br(e($letterhead['payment'])); ?></p>
            <p>Order online at <strong><?php echo e($letterhead['website']); ?></strong></p>
            <h3 style="margin-top: 10px;">DELIVERY</h3>
            <p><?php echo e($letterhead['delivery']); ?></p>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>
</html>
<?php /**PATH /var/www/store/resources/views/exports/document.blade.php ENDPATH**/ ?>