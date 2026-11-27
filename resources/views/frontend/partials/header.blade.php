<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'পবনবাহিকা') — Modern Living</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<script>
  
  window.App = {
    csrfToken: @json(csrf_token()),
    cartAddUrl: @json(route('cart.add')),
    buyNowStore: @json(route('buy-now.store')),
    wishlistToggle: @json(route('wishlist.toggle')),
    loginUrl: @json(route('login')),
    recentViewClear: @json(route('recently-viewed.clear')),
  };

  async function postJson(url, data = {}) {
    const res = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept':       'application/json',   // ← এটাই আসল
            'X-CSRF-TOKEN': window.App.csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(data),
    });

    // Login নেই / session শেষ
    if (res.status === 401 || res.status === 419) {
        window.location.href = window.App.loginUrl;
        return null;
    }

    // Rate limit
    if (res.status === 429) {
        const body = await res.json().catch(() => ({}));
        showToast(body.message || 'অনেক বেশি request। একটু পরে চেষ্টা করুন।', 'error');
        return null;
    }

    if (!res.ok && res.status !== 422) {
        throw new Error('HTTP ' + res.status);
    }

    return res.json();
  }
</script>
@vite(['resources/css/app.css','resources/js/app.js'])
@stack('styles')
</head>