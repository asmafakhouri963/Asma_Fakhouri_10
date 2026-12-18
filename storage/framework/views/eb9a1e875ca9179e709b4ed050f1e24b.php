<a href="<?php echo e(route('communities.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('communities.*')]); ?>">المجتمعات</a>
<?php if(auth()->guard()->check()): ?>
    <a href="<?php echo e(route('organizer.home')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('organizer.*')]); ?>">لوحة المنظم</a>
<?php endif; ?>
<?php /**PATH /home/claude/lamma/Modules/Communities/Resources/views/partials/nav.blade.php ENDPATH**/ ?>