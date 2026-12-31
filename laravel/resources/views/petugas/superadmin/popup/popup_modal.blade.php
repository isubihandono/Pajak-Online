<div class="modal fade" id="modal-program" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="dialog">
      <div class="modal-content">
        <div class="modal-body panel-modal-program">
            <button type="button" class="close program-modal-close" data-dismiss="modal">&times;</button>
            <a href="{{ (!empty($popup->link_url)) ? $popup->link_url : 'javascript:;'}}" target="_blank">
                @if (!empty($image))
                    <img src="{{ $image['data'] }}" alt="{{ $popup->judul_berita }}" style="width: 100% !important; height:auto !important;">
                @endif
            </a>
            <div class="popup-desc">
                {!! (!empty($popup->berita)) ? '<p>'.$popup->berita.'</p>' : ''!!}
            </div>
        </div>
      </div>
    </div>
</div>
