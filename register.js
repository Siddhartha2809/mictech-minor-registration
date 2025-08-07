document.addEventListener('DOMContentLoaded', function() {
  var branchSelect = document.getElementById('branch');
  var minorCourseSelect = document.getElementById('minor_course');
  var form = document.getElementById('registerForm');

  var allCourseOptions = Array.from(minorCourseSelect.options).map(function(opt) {
    return { value: opt.value, text: opt.text };
  });

  function updateCourseOptions() {
    var selectedBranch = branchSelect.value;
    minorCourseSelect.innerHTML = '';

    var defaultOption = allCourseOptions.find(opt => opt.value === '');
    if (defaultOption) {
      minorCourseSelect.appendChild(new Option(defaultOption.text, defaultOption.value));
    }

    allCourseOptions.forEach(function(opt) {
      if (opt.value !== '' && opt.value !== selectedBranch) {
        minorCourseSelect.appendChild(new Option(opt.text, opt.value));
      }
    });

    minorCourseSelect.selectedIndex = 0;
  }

  branchSelect.addEventListener('change', updateCourseOptions);
  updateCourseOptions();

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    var formData = new FormData(form);

    fetch('register.php', {
      method: 'POST',
      body: formData,
    })
    .then(function(response) {
      return response.json();
    })
    .then(function(data) {
      if (data.success) {
        alert(data.message || 'Registration Successful!');
        form.reset();
        updateCourseOptions();
        window.location.href = 'registrationform.html';
      } else {
        alert(data.message || 'Registration failed. Please try again.');
      }
    })
    .catch(function(error) {
      alert('Error submitting form. Please try again later.');
      console.error('Submit error:', error);
    });
  });
});
