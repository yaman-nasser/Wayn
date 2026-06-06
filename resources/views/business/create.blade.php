<form method="POST" action="/business/register">
    @csrf

    <input type="text" name="name" placeholder="Business Name">

    <select name="type">
        <option value="hotel">Hotel</option>
        <option value="restaurant">Restaurant</option>
        <option value="guide">Guide</option>
    </select>

    <input type="text" name="phone" placeholder="Phone">
    <input type="text" name="address" placeholder="Address">

    <textarea name="description" placeholder="Description"></textarea>

    <select name="city_id">
        @foreach($cities as $city)
            <option value="{{ $city->id }}">{{ $city->name }}</option>
        @endforeach
    </select>

    <button type="submit">Submit</button>
</form>