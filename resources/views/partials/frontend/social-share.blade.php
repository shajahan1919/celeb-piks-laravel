                        {{-- Social Sharing --}}
                        <div class="axil-social social-layout-1 {{ $shareSize ?? 'size-small' }} gap-12">

                            <ul>

                                {{-- Facebook --}}
                                <li class="facebook">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($post->url) }}"
                                        aria-label="Share on Facebook"
                                    >

                                        <i class="solid-facebook2"></i>

                                    </a>

                                </li>


                                {{-- X / Twitter --}}
                                <li class="twitter">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://twitter.com/intent/tweet?url={{ urlencode($post->url) }}&text={{ urlencode($post->title) }}"
                                        aria-label="Share on X"
                                    >

                                        <i class="regular-twitter"></i>

                                    </a>

                                </li>


                                {{-- Email --}}
                                <li class="mail-fast">

                                    <a
                                        href="mailto:?subject={{ urlencode($post->title) }}&body={{ urlencode($post->url) }}"
                                        aria-label="Share by email"
                                    >

                                        <i class="regular-mail-fast"></i>

                                    </a>

                                </li>


                                {{-- WhatsApp --}}
                                <li class="whatsapp" style="background:#25D366;border-radius:50%">

                                    <a
                                        target="_blank"
                                        rel="noopener"
                                        href="https://wa.me/?text={{ urlencode($post->title . ' ' . $post->url) }}"
                                        aria-label="Share on WhatsApp"
                                    >

                                        <i class="regular-arrow-right"></i>

                                    </a>

                                </li>

                            </ul>

                        </div>


