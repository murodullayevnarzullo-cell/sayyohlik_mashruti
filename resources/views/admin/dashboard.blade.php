@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">Sayyohlik Marshrutlari Ro‘yxati</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($mashrutlar as $mashrut)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    @if($mashrut->rasm)
                        <img src="{{ $mashrut->rasm }}" class="card-img-top" alt="{{ $mashrut->viloyat }}" style="height: 220px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/400x220?text=Rasm+mavjud+emas" class="card-img-top" alt="no image">
                    @endif

                    <div class="card-body text-center">
                        <h5 class="card-title text-primary">{{ $mashrut->viloyat }}</h5>
                        <p class="card-text mb-1"><strong>Tuman:</strong> {{ $mashrut->tuman }}</p>
                        <p class="card-text mb-2"><strong>Manzil:</strong> {{ $mashrut->manzil_nomi }}</p>

                        <div class="d-flex justify-content-center">

                            @if($mashrut->manzil_linki)
                                <a href="{{ $mashrut->manzil_linki }}" class="btn btn-sm btn-outline-info me-2">Ko‘rish</a>
                            @endif
                            <form action="{{ route('mashrutlar.destroy', $mashrut->id) }}" method="POST" onsubmit="return confirm('Rostdan ham o‘chirmoqchimisiz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">O‘chirish</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mt-5">
                <div class="alert alert-warning">
                    Hozircha hech qanday marshrut mavjud emas.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
