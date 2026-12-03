<div id="course-results">
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Status</th><Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->status }}</td>
                    <td class="d-flex gap-1">
    <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-secondary">Detail</a>

   @if(in_array(auth()->user()->role, ['admin', 'operator']))
    <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-primary">Edit</a>
@endif

@if(auth()->user()->role === 'admin')
    <form action="{{ route('courses.destroy', $course) }}" method="POST"
          onsubmit="return confirm('Hapus kursus ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
    </form>
@endif
</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Tidak ada kursus yang sesuai pencarian/filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $courses->links() }}
    </div>
</div>