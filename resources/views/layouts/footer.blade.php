<!-- App Footer start -->
@if(Auth::user()->email_verified_at != null)
<div class="app-footer">
    <span>© Rgptech {{ date('Y') }}</span>
</div>
@endif
<!-- App footer end -->





