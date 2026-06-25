@extends('layouts.user')

@section('title','Available Exams')

@section('content')

<h2 class="fw-bold mb-4">Available Exams</h2>

<div id="exams-container">
    <div class="row">

    @forelse($exams as $exam)

    <div class="col-md-4 mb-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h4 class="fw-bold">
                    {{ $exam->title }}
                </h4>

                <p class="text-muted">
                    {{ $exam->description }}
                </p>

                <p>
                    <strong>Duration :</strong>
                    {{ $exam->duration }} Minutes
                </p>

            </div>

            <div class="card-footer bg-white border-0">

                <a href="{{ route('exam.start',$exam->id) }}"
                   class="btn btn-primary w-100">

                    Start Exam

                </a>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-warning">
            No Active Exam Available.
        </div>

    </div>

    @endforelse

    </div>

    <div class="mt-4">
        {{ $exams->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.body.addEventListener('click', function(e) {
        let link = e.target.closest('.pagination a');
        if (link) {
            e.preventDefault();
            let url = link.href;
            
            let container = document.getElementById('exams-container');
            container.style.opacity = '0.5';
            
            fetch(url)
            .then(response => response.text())
            .then(html => {
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');
                
                container.innerHTML = doc.getElementById('exams-container').innerHTML;
                container.style.opacity = '1';
                
                window.history.pushState(null, '', url);
            });
        }
    });
});
</script>

@endsection