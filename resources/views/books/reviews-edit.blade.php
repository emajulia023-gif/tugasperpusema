@extends('layouts.app')

@section('title', 'Edit Ulasan - Perpustakaan Online')

@section('content')
<div class="row justify-content-center" style="padding: 40px 0;">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-body p-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 style="color: #333;"><i class="fas fa-edit"></i> Edit Ulasan</h2>
                        <p style="color: #666;">Perbarui ulasan Anda untuk buku {{ $book->title }}.</p>
                    </div>
                    <a href="{{ route('books.reviews.index', $book) }}" class="btn btn-secondary-custom btn-custom">Kembali</a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger-custom alert-custom mb-4">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('books.reviews.update', [$book, $review]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="rating" class="form-label" style="color: #333; font-weight: 500;">Rating</label>
                        <select id="rating" name="rating" class="form-select form-control-custom" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>{{ $i }} bintang</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="form-label" style="color: #333; font-weight: 500;">Komentar</label>
                        <textarea id="comment" name="comment" class="form-control form-control-custom" rows="5" required>{{ old('comment', $review->comment) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom btn-custom">Simpan Perubahan</button>
                    </div>
                </form>
                <form action="{{ route('books.reviews.destroy', [$book, $review]) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?');" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary-custom btn-custom">Hapus Ulasan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
