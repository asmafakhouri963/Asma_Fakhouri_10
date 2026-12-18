<?php if(auth()->guard()->check()): ?>
    <a href="<?php echo e(route('registrations.mine')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('registrations.mine')]); ?>">تسجيلاتي</a>
<?php endif; ?>
<?php /**PATH /home/claude/lamma/Modules/Registrations/Resources/views/partials/nav.blade.php ENDPATH**/ ?>