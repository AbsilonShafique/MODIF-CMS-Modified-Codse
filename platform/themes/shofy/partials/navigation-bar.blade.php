@if (theme_option('enabled_bottom_menu_bar_on_mobile', true))
    <div id="tp-bottom-menu-sticky" class="tp-mobile-menu d-lg-none">
        <div class="container">
            <div @class(['row', 'row-cols-5' => is_plugin_active('ecommerce'), 'row-cols-2' => ! is_plugin_active('ecommerce')])>
                @if (is_plugin_active('ecommerce'))
                    <!-- <div class="col">
                        <div class="text-center tp-mobile-item">
                            <a href="{{ route('public.products') }}" class="tp-mobile-item-btn">
                                <x-core::icon name="ti ti-shopping-bag" />
                                <span>{{ __('Store') }}</span>
                            </a>
                        </div>
                    </div> -->

                    <div class="col">
                        <div class="text-center tp-mobile-item">
                                <a href="https://modif.com.bd/" class="tp-mobile-item-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 8.5V13.5C20 17.2712 20 19.1569 18.8284 20.3284C17.6569 21.5 15.7712 21.5 12 21.5C8.22876 21.5 6.34315 21.5 5.17157 20.3284C4 19.1569 4 17.2712 4 13.5V8.5" stroke="#545454"/>
                                <path d="M22 10.5L17.6569 6.33548C14.9902 3.77849 13.6569 2.5 12 2.5C10.3431 2.5 9.00981 3.77849 6.34315 6.33548L2 10.5" stroke="#545454" stroke-linecap="round"/>
                                </svg>

                                <span>{{ __('Home') }}</span>
                            </a>
                        </div>
                    </div>
                 @endif
                <!-- <div class="col">
                    <div class="text-center tp-mobile-item">
                        <button class="tp-mobile-item-btn tp-search-open-btn">
                            <x-core::icon name="ti ti-search" />
                            <span>{{ __('Search') }}</span>
                        </button>
                    </div>
                </div> -->

                        <div class="col">
                            <div class="text-center tp-mobile-item">
                                <a href="{{ route('public.products') }}" class="tp-mobile-item-btn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.9668 10.4958V15.4976C2.9668 18.3271 2.9668 19.7418 3.84548 20.6208C4.72416 21.4998 6.13837 21.4998 8.9668 21.4998H14.9668C17.7952 21.4998 19.2094 21.4998 20.0881 20.6208C20.9668 19.7418 20.9668 18.3271 20.9668 15.4976V10.4958" stroke="#545454" stroke-linecap="round"/>
                                <path d="M6.9668 17.993H10.9668" stroke="#545454" stroke-linecap="round"/>
                                <path d="M10.1038 8.41812C9.82182 9.43652 8.79628 11.1933 6.84777 11.4479C5.12733 11.6727 3.82246 10.9217 3.48916 10.6077C3.12168 10.3531 2.28416 9.53836 2.07906 9.02916C1.87395 8.51996 2.11324 7.41669 2.28416 6.9669L2.96743 4.98851C3.13423 4.49159 3.5247 3.31629 3.92501 2.91876C4.32533 2.52123 5.13581 2.50394 5.4694 2.50394H12.4749C14.2781 2.52941 18.2209 2.48786 19.0003 2.50394C19.7797 2.52002 20.2481 3.17336 20.3848 3.45342C21.5477 6.27024 22 7.88346 22 8.57088C21.8482 9.30419 21.22 10.6869 19.0003 11.2951C16.6933 11.9272 15.3854 10.6978 14.9751 10.2258M9.15522 10.2258C9.47997 10.6246 10.4987 11.4275 11.9754 11.4479C13.4522 11.4682 14.7273 10.4379 15.1802 9.92026C15.3084 9.7675 15.5853 9.31431 15.8725 8.41812" stroke="#545454" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                    <span>{{ __('Store') }}</span>
                                </a>
                            </div>
                        </div>

                @if (is_plugin_active('ecommerce'))
                    @if (EcommerceHelper::isWishlistEnabled())
                        <!-- <div class="col">
                            <div class="text-center tp-mobile-item">
                                <a href="{{ route('public.wishlist') }}" class="tp-mobile-item-btn">
                                    <x-core::icon name="ti ti-heart" />
                                    <span>{{ __('Wishlist') }}</span>
                                </a>
                            </div>
                        </div> -->


                        <div class="col">
                                <div class="text-center tp-mobile-item">
                                    <a href="https://wa.me/+8801601933229?text=Hello%20I%20need%20help" target="_blank" class="tp-mobile-item-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.3789 2.27907 14.6926 2.78382 15.8877C3.06278 16.5481 3.20226 16.8784 3.21953 17.128C3.2368 17.3776 3.16334 17.6521 3.01642 18.2012L2 22L5.79877 20.9836C6.34788 20.8367 6.62244 20.7632 6.87202 20.7805C7.12161 20.7977 7.45185 20.9372 8.11235 21.2162C9.30745 21.7209 10.6211 22 12 22Z" stroke="#545454" stroke-linejoin="round"/>
                                    <path d="M8.58815 12.3773L9.45909 11.2956C9.82616 10.8397 10.2799 10.4153 10.3155 9.80826C10.3244 9.65494 10.2166 8.96657 10.0008 7.58986C9.91601 7.04881 9.41086 7 8.97332 7C8.40314 7 8.11805 7 7.83495 7.12931C7.47714 7.29275 7.10979 7.75231 7.02917 8.13733C6.96539 8.44196 7.01279 8.65187 7.10759 9.07169C7.51023 10.8548 8.45481 12.6158 9.91948 14.0805C11.3842 15.5452 13.1452 16.4898 14.9283 16.8924C15.3481 16.9872 15.558 17.0346 15.8627 16.9708C16.2477 16.8902 16.7072 16.5229 16.8707 16.165C17 15.8819 17 15.5969 17 15.0267C17 14.5891 16.9512 14.084 16.4101 13.9992C15.0334 13.7834 14.3451 13.6756 14.1917 13.6845C13.5847 13.7201 13.1603 14.1738 12.7044 14.5409L11.6227 15.4118" stroke="#545454"/>
                                    </svg>

                                        <span>{{ __('WhatsApp') }}</span>
                                    </a>
                                </div>
                        </div>


                  


                    @endif
                    <!-- <div class="col">
                        <div class="text-center tp-mobile-item">
                            <a
                                href="{{ auth('customer')->check() ? route('customer.overview') : route('customer.login') }}"
                                class="tp-mobile-item-btn"
                                @auth('customer')
                                    title="{{ auth('customer')->user()->name }}"
                                @endauth
                            >
                                <x-core::icon name="ti ti-user" />
                                <span>{{ __('Account') }}</span>
                            </a>
                        </div>
                    </div> -->



                    <div class="col">
                        <div class="text-center tp-mobile-item">
                            <button class="tp-mobile-item-btn tp-search-open-btn">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 17.5L22 22" stroke="#545454" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20C15.9706 20 20 15.9706 20 11Z" stroke="#545454" stroke-linejoin="round"/>
                            </svg>

                                <span>{{ __('Search') }}</span>
                            </button>
                        </div>
                    </div>
                  

                @endif
                <!-- <div class="col">
                    <div class="text-center tp-mobile-item">
                        <button class="tp-mobile-item-btn tp-offcanvas-open-btn">
                            <x-core::icon name="ti ti-menu-2" />
                            <span>{{ __('Menu') }}</span>
                        </button>
                    </div>
                </div> -->

                    <div class="col">
                        <div class="text-center tp-mobile-item">
                            <a
                                href="{{ auth('customer')->check() ? route('customer.overview') : route('customer.login') }}"
                                class="tp-mobile-item-btn"
                                @auth('customer')
                                    title="{{ auth('customer')->user()->name }}"
                                @endauth
                            >

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#545454"/>
                            <path d="M7.5 17C9.8317 14.5578 14.1432 14.4428 16.5 17M14.4951 9.5C14.4951 10.8807 13.3742 12 11.9915 12C10.6089 12 9.48797 10.8807 9.48797 9.5C9.48797 8.11929 10.6089 7 11.9915 7C13.3742 7 14.4951 8.11929 14.4951 9.5Z" stroke="#545454" stroke-linecap="round"/>
                            </svg>



                                <span>{{ __('Account') }}</span>
                            </a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
@endif
