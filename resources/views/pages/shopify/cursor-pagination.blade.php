<div class="shopify-cursor">
<span class="font_13_gray">Page {{ $pageNumber }} · {{ count($listing['nodes']) }} records on this page</span>
<div class="d-flex align-items-center" style="gap:5px">
@if($pageNumber>1)
<a class="gray_button" href="{{ request()->fullUrlWithoutQuery(['cursor','page']) }}">First</a>
@if($previousCursor!==null)
<a class="gray_button" href="{{ request()->fullUrlWithQuery(['page'=>$pageNumber-1,'cursor'=>$previousCursor]) }}">Previous</a>
@else
<button class="gray_button" disabled>Previous</button>
@endif
@else
<button class="gray_button" disabled>Previous</button>
@endif
<button class="green_button" disabled>{{ $pageNumber }}</button>
@if($listing['pageInfo']['hasNextPage'])
<a class="gray_button" href="{{ request()->fullUrlWithQuery(['page'=>$pageNumber+1,'cursor'=>$listing['pageInfo']['endCursor']]) }}">Next</a>
@else
<button class="gray_button" disabled>Next</button>
@endif
</div></div>