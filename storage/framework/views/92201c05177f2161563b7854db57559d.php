<article <?php echo e($attributes->class(['card', 'event-card', 'almost-full' => $almostFull])); ?>>
    <?php if($coverUrl): ?>
        <img class="cover" src="<?php echo e($coverUrl); ?>" alt="<?php echo e($event->title); ?>" loading="lazy">
    <?php else: ?>
        <div class="cover" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="body">
        <div>
            <?php if (isset($component)) { $__componentOriginal441afb93b095f5103edce084289ee9f4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal441afb93b095f5103edce084289ee9f4 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\StatusBadge::resolve(['status' => $event->type] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\StatusBadge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $attributes = $__attributesOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__attributesOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $component = $__componentOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__componentOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?>
            <?php if($event->members_only): ?>
                <span class="badge badge-gray">للأعضاء فقط</span>
            <?php endif; ?>
        </div>

        <h3><a href="<?php echo e(route('events.show', $event)); ?>"><?php echo e($event->title); ?></a></h3>

        <div class="meta">🗓️ <?php echo e(\Modules\Core\Support\DateFormatter::format($event->starts_at)); ?></div>
        <div class="meta">📍 <?php echo e($event->city ?? 'أونلاين'); ?><?php if($event->venue): ?> · <?php echo e($event->venue); ?><?php endif; ?></div>
        <?php if($community): ?>
            <div class="meta">👥 <a href="<?php echo e(route('communities.show', $community->slug)); ?>"><?php echo e($community->name); ?></a></div>
        <?php endif; ?>

        <div class="footer-row">
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['seats', 'full' => $isFull]); ?>"><?php echo e(\Modules\Core\Support\SeatsFormatter::label($event)); ?></span>
            <?php if($event->relationLoaded('category')): ?>
                <span class="muted"><?php echo e($event->category->name); ?></span>
            <?php endif; ?>
        </div>

        <?php echo e($slot ?? ''); ?>

    </div>
</article>
<?php /**PATH /home/claude/lamma/Modules/Events/Resources/views/components/card.blade.php ENDPATH**/ ?>