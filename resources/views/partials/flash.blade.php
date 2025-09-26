@if(session('error'))
<div class="alert-error">{{ session('error') }}</div>
@endif

@if(session('success'))
<div class="alert-success">{{ session('success') }}</div>
@endif
<style>
    /* Success Message */
    .alert-success {
        background-color: #4CAF50;
        /* Green */
        color: white;
        padding: 10px;
        border-radius: 5px;
        margin: 15px 0;
        text-align: center;
    }

    /* Error Message */
    .alert-error {
        background-color: #f44336;
        color: white;
        padding: 10px;
        border-radius: 5px;
        margin: 15px 0;
        text-align: center;
    }
</style>