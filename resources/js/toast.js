// Remove o toast após 3 segundos
setTimeout(function() {
    const $toast = document.getElementById('toast');
    console.log($toast);
    if ($toast) {
        $toast.remove();
    }
}, 3000);
