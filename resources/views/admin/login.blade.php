<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <!-- Material Design Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.x/css/materialdesignicons.min.css" rel="stylesheet">
    <!-- Vuetify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/vuetify@3/dist/vuetify.min.css" rel="stylesheet">
    <style>
        body { margin:0; background:#121212; font-family: 'Roboto', sans-serif; }
        .glass-card { background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); }
    </style>
</head>
<body>
<div id="app">
    <v-app>
        <v-main class="d-flex align-center justify-center" style="height:100vh;">
            <v-card width="400" class="pa-6 glass-card" elevation="12">
                <v-card-title class="justify-center">Admin Login</v-card-title>
                <v-card-text>
                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <v-text-field name="email" label="Email" required></v-text-field>
                        <v-text-field name="password" label="Password" type="password" required></v-text-field>
                        <v-btn type="submit" color="primary" block class="mt-4">Login</v-btn>
                        @if ($errors->any())
                            <v-alert type="error" class="mt-3">{{ $errors->first() }}</v-alert>
                        @endif
                    </form>
                </v-card-text>
            </v-card>
        </v-main>
    </v-app>
</div>

<!-- Vue 3 CDN -->
<script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.prod.min.js"></script>
<!-- Vuetify 3 CDN (requires Vue) -->
<script src="https://cdn.jsdelivr.net/npm/vuetify@3/dist/vuetify.min.js"></script>
<script>
    const { createApp } = Vue;
    const { createVuetify } = Vuetify;
    const vuetify = createVuetify();
    createApp({}).use(vuetify).mount('#app');
</script>
</body>
</html>
