<style>
    .fade-out {
        position: relative;
        overflow: hidden;
    }

    .fade-out::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 30%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.9));
    }

    .arrow {
        position: absolute;
        top: calc(50% - 10px);
        right: 60px;
        transform: rotate(-90deg);
        cursor: pointer;
    }
    
    .arrow span {
        display: block;
        width: 1.5vw;
        height: 1.5vw;
        border-bottom: 5px solid gray;
        border-right: 5px solid gray;
        transform: rotate(45deg);
        margin: -10px;
        animation: animate 2s infinite;
    }
    
    .arrow span:nth-child(2) {
        animation-delay: -0.2s;
    }
    
    .arrow span:nth-child(3) {
        animation-delay: -0.4s;
    }
    
    @keyframes animate {
        0% {
            opacity: 0;
            transform: rotate(45deg) translate(-20px, -20px);
        }
        50% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: rotate(45deg) translate(20px, 20px);
        }
    }
</style>


<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Welcome!</h4>
                        <h5 class="text-muted mb-0">Grade {{ auth()->user()->user_metas->grade }} - ({{ auth()->user()->name }}) - {{ auth()->user()->user_metas->medium }} Medium</h5>
                    </div>
                    <i class="fas fa-graduation-cap fa-3x text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="col-8 card shadow-sm border-0 p-3">
                <h5 class="fw-bold mb-3">Subjects</h5>
                <div class="row g-3" style="min-height: 300px;">
                    @foreach($joinedClasses as $class)
                        @php
                            $hex = ltrim($class->color, '#');
                            $r = hexdec(substr($hex, 0, 2));
                            $g = hexdec(substr($hex, 2, 2));
                            $b = hexdec(substr($hex, 4, 2));
            
                            $brightness = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
            
                            $textColor = $brightness < 128 ? 'text-light' : 'text-dark';
                        @endphp
            
                        <div class="col-md-4">
                            <div class="p-3 rounded shadow-sm {{ $textColor }}" style="background-color: {{ $class->color }};" role="button" onclick="window.location.href='{{ route('classes', ['view' => $class->id]) }}'">
                                <div class="fw-semibold">{{ $class->subject }}</div>
                                <div class="small">{{ $class->day }} at {{ date('h:i A', strtotime($class->start_time)) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        
            <div class="col-4">
                
            </div>
        </div>
    </div>
</div>