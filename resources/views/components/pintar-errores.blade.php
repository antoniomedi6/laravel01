@props(['nombreError'])
@error($nombreError)
<p class="mt-1 text-red-400 italic">
    {{ $message }}
</p>
@enderror
