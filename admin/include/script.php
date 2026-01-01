<!-- Bootstrap JS -->
<script src="<?=STATIC_URL?>vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- Vendor -->
<script src="<?=STATIC_URL?>vendor/overlay-scrollbar/js/overlayscrollbars.min.js"></script>
<script src="<?=STATIC_URL?>vendor/apexcharts/js/apexcharts.min.js"></script>
<script src="<?=STATIC_URL?>vendor/tiny-slider/tiny-slider.js"></script>
<!-- ThemeFunctions -->
<script src="<?=STATIC_URL?>js/functions.js"></script>

  <script>
    $(document).ready(function() {
      $('#summernote').summernote({
        height: 300,
        callbacks: {
          onImageUpload: function(files) {
            uploadImage(files[0], $(this));
          }
        }
      });

      function uploadImage(file, editor) {
        var data = new FormData();
        data.append("file", file);

        $.ajax({
          url: 'upload.php',
          type: 'POST',
          data: data,
          cache: false,
          contentType: false,
          processData: false,
          success: function(response) {
            try {
              var json = JSON.parse(response);
              if (json.link) {
                editor.summernote('insertImage', json.link);
              } else {
                console.error("Upload failed", json);
              }
            } catch (e) {
              console.error("Invalid response:", response);
            }
          },
          error: function(xhr, status, error) {
            console.error("Image upload error:", error);
          }
        });
      }
    });
  </script>
  <script>
$(document).ready(function() {
    $('.datatable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true
    });
});
</script>
<script>
function getYouTubeID(url) {
  try {
    // Handle normal, short, and embed YouTube links
    const regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
    const match = url.match(regExp);
    return match && match[1] ? match[1] : '';
  } catch {
    return '';
  }
}

function showYouTubePreview() {
  const input = document.getElementById('ytLink');
  const preview = document.getElementById('videoPreview');
  const url = input.value.trim();
  const videoId = getYouTubeID(url);

  if (videoId) {
    preview.innerHTML = `<iframe width="100%" height="250" src="https://www.youtube.com/embed/${videoId}" frameborder="0" allowfullscreen></iframe>`;
  } else {
    preview.innerHTML = `<p class="text-muted">Video preview will appear here</p>`;
  }
}

// Live update while typing
document.getElementById('ytLink').addEventListener('input', showYouTubePreview);

// Auto show preview if input has a value on load
window.addEventListener('DOMContentLoaded', function() {
  showYouTubePreview();
});
</script>

<!-- Custom JS -->

<script>
    document.getElementById("generate-slug").addEventListener("click", function () {

    let name = document.getElementById("name").value.trim();
    let title = document.getElementById("title").value.trim();

    // If name empty → use title
    let text = name !== "" ? name : title;

    // Generate slug
    let slug = text
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-') // replace spaces & symbols with -
        .replace(/^-+|-+$/g, '');    // remove leading/trailing -

    document.getElementById("slug").value = slug;
});

</script>
