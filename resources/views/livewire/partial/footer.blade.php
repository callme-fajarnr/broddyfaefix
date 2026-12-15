<footer class="footer">
    <div class="container-fluid">
        <div class="footer-content">

            <div class="footer-left">
                <a href="{{ url('/info') }}">PROFILE</a>

                @if(!empty($info->instagram))
                    <a href="{{ \App\Support\Outbound::url('info-instagram', $info) }}" target="_blank" rel="noopener nofollow">INSTAGRAM</a>
                @endif

                @if(!empty($info->youtube))
                    <a href="{{ \App\Support\Outbound::url('info-youtube', $info) }}" target="_blank" rel="noopener nofollow">YOUTUBE</a>
                @endif

                @if(!empty($info->xhs))
                    <a href="{{ $info->xhs }}" target="_blank" rel="noopener nofollow">小红书</a>
                @endif
            </div>

        </div>
    </div>
</footer>