@extends('layout')

@section('title', 'Agenda Siswa')

@push('styles')
<link rel="stylesheet" href="{{ asset('style/berita.css') }}">
@endpush

@push('script')
<script>
    function escapeHtml(str) {
    return String(str ?? "")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;")
  }

  function updateHeadline(imageSrc, title, description) {
    const img = document.getElementById("headline-img")
    const t = document.getElementById("headline-title")
    const d = document.getElementById("headline-text")

    if (!img || !t || !d) return

    img.src = imageSrc
    img.alt = title
    t.textContent = title

    const safe = escapeHtml(description)
    d.innerHTML = safe.replaceAll("\n", "<br>")
  }

  function updateHeadlineFromEl(el) {
    updateHeadline(el.dataset.image, el.dataset.title, el.dataset.desk)
  }
</script>
@endpush

@section('content')
<div class="headline-container">
    <div class="topheadline">
        <div class="left">
            <div class="title">
                <h3>Seputar Kegiatan</h3>
            </div>

            @if($latest && !empty($latest->slug))
            <div class="img" id="main-img">
                {{-- <img id="headline-img" src="{{ $latest->image_url }}" alt="{{ $latest->activity_title }}" /> --}}
                <img id="headline-img" src="{{ $latest->image_url }}" alt="{{ $latest->activity_title }}">
            </div>

            <div class="text" id="main-description">
                <div class="title">
                    <h3 id="headline-title">{{ $latest->activity_title }}</h3>
                </div>
                <div class="description" id="headline-text">
                    <p>{!! nl2br(e($latest->activity_desk)) !!}</p>
                </div>
            </div>
            @else
            <p class="text-center">Belum ada berita.</p>
            @endif
        </div>

        <div class="right">
            <div class="title">
                <h3>Lainnya</h3>
            </div>

            <div class="topnews">
                @forelse($others as $activity)
                @continue(empty($activity->slug))

                <div class="news" data-image="{{ $activity->image_url }}" data-title="{{ $activity->activity_title }}"
                    data-desk="{{ $activity->activity_desk }}" onclick="updateHeadlineFromEl(this)">
                    <div class="img">
                        <img src="{{ $activity->image_url }}" alt="{{ $activity->activity_title }}" class="news-img" />
                    </div>
                    <div class="text">
                        <div class="title">
                            <p>{{ $activity->activity_title }}</p>
                        </div>
                    </div>
                </div>

                @empty
                <p class="text-center">Belum ada berita lainnya.</p>
                @endforelse
            </div>

            <div class="mt-3">
                {{ $others->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
