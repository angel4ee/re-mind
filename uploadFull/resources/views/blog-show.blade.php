@include('layout.header')
<x-post-detail :post="$post" :back-route="route('blog.index')" :back-label="__('posts.back_to_blogs')" />
@include('layout.footer')
