document.addEventListener('DOMContentLoaded', () => {
  const imageUpload = document.getElementById('imageUpload');
  const uploadForm = document.getElementById('uploadForm');

  imageUpload.addEventListener('change', () => uploadForm.submit());
});