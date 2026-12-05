<!-- Footer-->
<footer class="bg-white py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0">
                    &copy; {{ app_name() }} - <script>document.write(new Date().getFullYear())</script>. {!! setting('footer_text') !!}</div></div>
                    <div class="col-auto">
                        <a class="btn btn-outline fw-bolder small" href="/categories">{{__('Categories')}}</a>
                        <span class="mx-1">&middot;</span>
                        <a class="btn btn-outline fw-bolder small" href="/tags">{{__('Tags')}}</a>
                        <span class="mx-1">&middot;</span>
                        <a class="btn btn-outline fw-bolder small" href="/comments">{{__('Comments')}}</a>
                        <span class="mx-1">&middot;</span>
                        <a class="btn btn-outline fw-bolder small" href="/privacy">Privacy</a>
                        <span class="mx-1">&middot;</span>
                        <a class="btn btn-outline fw-bolder small" href="/terms">Terms</a>
                        <span class="mx-1">&middot;</span>
                        <a class="btn btn-outline fw-bolder small" href="/contact">Contact</a>
                    </div>
                </div>
            </div>
</footer>