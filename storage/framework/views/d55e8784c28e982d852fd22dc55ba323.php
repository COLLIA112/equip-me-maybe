
<section aria-labelledby="profile-password-heading">

    <header class="mb-6 flex items-start gap-4">

        <span class="profile-security-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
              aria-hidden="true">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.75"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 3 3 7v5c0 5 4 8 9 10 5-2 9-5 9-10V7L12 3z"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

        </span>

        <div class="min-w-0">

            <h2 id="profile-password-heading"
                class="text-xl font-bold text-slate-950">

                <?php echo e(__('Update Password')); ?>


            </h2>

            <p class="mt-1 text-sm leading-relaxed text-slate-600">

                <?php echo e(__('Ensure your account is using a long, random password to stay secure.')); ?>


            </p>

        </div>

    </header>

    

    <div class="profile-security-notice mb-5 flex items-start gap-3 rounded-xl border p-4">

        <svg class="h-5 w-5 shrink-0"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.75"
             stroke-linecap="round"
             aria-hidden="true">

            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5 M12 8h.01"/>

        </svg>

        <div class="min-w-0">

            <p class="text-sm font-bold">

                Keep your account secure

            </p>

            <p class="mt-1 text-sm leading-relaxed">

                Use a strong, unique password that you do not use on other websites.

            </p>

        </div>

    </div>

    <form method="post"
          action="<?php echo e(route('password.update')); ?>"
          class="space-y-5">

        <?php echo csrf_field(); ?>
        <?php echo method_field('put'); ?>

        <?php $__currentLoopData = [
            [
                'id' => 'update_password_current_password',
                'name' => 'current_password',
                'label' => 'Current Password',
                'autocomplete' => 'current-password',
                'placeholder' => 'Enter your current password',
            ],
            [
                'id' => 'update_password_password',
                'name' => 'password',
                'label' => 'New Password',
                'autocomplete' => 'new-password',
                'placeholder' => 'Enter your new password',
            ],
            [
                'id' => 'update_password_password_confirmation',
                'name' => 'password_confirmation',
                'label' => 'Confirm Password',
                'autocomplete' => 'new-password',
                'placeholder' => 'Confirm your new password',
            ],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div x-data="{ showPassword: false }"
                 class="profile-field-panel rounded-xl border p-4 sm:p-5">

                <label for="<?php echo e($field['id']); ?>"
                       class="block text-sm font-semibold">

                    <?php echo e(__($field['label'])); ?>


                </label>

                <div class="relative mt-2">

                    <svg class="profile-input-icon pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.75"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <rect x="4" y="10"
                              width="16" height="11"
                              rx="2"/>

                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        <path d="M12 14v3"/>

                    </svg>

                    <input id="<?php echo e($field['id']); ?>"
                           name="<?php echo e($field['name']); ?>"
                           type="password"
                           :type="showPassword ? 'text' : 'password'"
                           autocomplete="<?php echo e($field['autocomplete']); ?>"
                           placeholder="<?php echo e($field['placeholder']); ?>"
                           <?php if($errors->updatePassword->has($field['name'])): ?>
                               aria-invalid="true"
                               aria-describedby="<?php echo e($field['id']); ?>-error"
                           <?php endif; ?>
                           class="profile-input profile-password-input block w-full">

                    <button type="button"
                            x-cloak
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Hide <?php echo e(strtolower($field['label'])); ?>' : 'Show <?php echo e(strtolower($field['label'])); ?>'"
                            aria-controls="<?php echo e($field['id']); ?>"
                            class="profile-password-toggle">

                        <svg x-show="!showPassword"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>

                        </svg>

                        <svg x-show="showPassword"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.75"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M3 3l18 18"/>
                            <path d="M10 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3 4"/>
                            <path d="M6 6C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 5-1.5"/>

                        </svg>

                    </button>

                </div>

                <?php if($errors->updatePassword->has($field['name'])): ?>

                    <div id="<?php echo e($field['id']); ?>-error"
                         role="alert">

                        <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->updatePassword->get($field['name']),'class' => 'mt-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->updatePassword->get($field['name'])),'class' => 'mt-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="profile-form-footer flex flex-wrap items-center gap-4 border-t pt-5">

            <button type="submit"
                    class="profile-save-button inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-semibold text-white">

                <svg class="h-5 w-5 shrink-0"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.75"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M12 3 3 7v5c0 5 4 8 9 10 5-2 9-5 9-10V7L12 3z"/>
                    <path d="m8 12 3 3 5-6"/>

                </svg>

                <?php echo e(__('Save')); ?>


            </button>

            <?php if(session('status') === 'password-updated'): ?>

                <span role="status"
                      class="profile-success-message inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold">

                    <svg class="h-5 w-5 shrink-0"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>

                    </svg>

                    <?php echo e(__('Saved.')); ?>


                </span>

            <?php endif; ?>

        </div>

    </form>

</section>
<?php /**PATH C:\Users\delrosario_re\Downloads\equip-me-maybe-main\equip-me-maybe-main\resources\views/profile/partials/update-password-form.blade.php ENDPATH**/ ?>