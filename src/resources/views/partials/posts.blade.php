@foreach($unseenPosts as $post)
    <x-post :post="$post" />
@endforeach