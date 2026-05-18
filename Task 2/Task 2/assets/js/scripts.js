document.addEventListener('DOMContentLoaded', function () {
    const enquiryForm = document.getElementById('enquiryForm');
    if (enquiryForm) {
        enquiryForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const formData = new FormData(enquiryForm);
            const alertBox = document.getElementById('enquiryAlert');
            alertBox.innerHTML = '';

            const response = await fetch('enquiry_submit.php', {
                method: 'POST',
                body: formData,
            });
            const result = await response.json();

            let alertClass = result.success ? 'alert-success' : 'alert-danger';
            alertBox.innerHTML = `<div class="alert ${alertClass}">${result.message}</div>`;
            if (result.success) {
                enquiryForm.reset();
            }
        });
    }

    const generateButton = document.getElementById('generateDescription');
    if (generateButton) {
        generateButton.addEventListener('click', async function () {
            const titleField = document.getElementById('title');
            const typeField = document.getElementById('propertyType');
            const cityField = document.getElementById('city');
            const descriptionField = document.getElementById('description');

            if (!titleField.value || !typeField.value || !cityField.value) {
                alert('Please enter title, property type and city before generating a description.');
                return;
            }

            generateButton.disabled = true;
            generateButton.textContent = 'Generating...';

            const data = new FormData();
            data.append('title', titleField.value);
            data.append('property_type', typeField.options[typeField.selectedIndex].text);
            data.append('city', cityField.value);

            try {
                const response = await fetch('../ai_generate.php', {
                    method: 'POST',
                    body: data,
                });
                const result = await response.json();
                if (result.success) {
                    descriptionField.value = result.description;
                } else {
                    alert(result.message || 'Failed to generate description.');
                }
            } catch (error) {
                alert('Unable to reach the AI endpoint.');
            } finally {
                generateButton.disabled = false;
                generateButton.textContent = 'Generate AI Description';
            }
        });
    }

    const featuredImage = document.getElementById('featuredImage');
    const imagePreview = document.getElementById('imagePreview');
    if (featuredImage && imagePreview) {
        featuredImage.addEventListener('change', function () {
            const file = featuredImage.files[0];
            if (!file) {
                imagePreview.classList.add('d-none');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('.delete-link').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!confirm('Delete this property permanently?')) {
                event.preventDefault();
            }
        });
    });
});
