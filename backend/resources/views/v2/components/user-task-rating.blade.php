<div class="widget">
    <div class="widget-title"><h3>Рейтинг за все время</h3></div>
    <div class="widget-content-delimiter"></div>
    <div class="widget-content">
        @foreach($ratings as $rating)
        <div class="widget-content-item">
            <div class="widget-rating">
                <div class="widget-rating-username">
                    {{ $rating->user->name }}
                </div>
                <div class="widget-rating-result">
                    {{ $rating['task_count'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
