// public/assets/js/main.js
// Simple client-side validation helpers
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('form[data-validate="true"]').forEach(function(form){
    form.addEventListener('submit', function(e){
      var valid = true;
      form.querySelectorAll('[data-required="true"]').forEach(function(inp){
        if (!inp.value || inp.value.trim() === '') { valid = false; inp.classList.add('invalid'); }
        else inp.classList.remove('invalid');
      });
      if (!valid) { e.preventDefault(); alert('Please fill required fields.'); }
    });
  });
});