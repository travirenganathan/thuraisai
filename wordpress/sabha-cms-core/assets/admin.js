jQuery(function ($) {
  // Single media picker for PDF, Logo, Video, Poster
  $(document).on('click', '.sabha-upload-btn', function (e) {
    e.preventDefault();
    const targetSelector = $(this).data('target');
    const mediaType = $(this).data('type') || 'image';

    const frame = wp.media({
      title: 'Select Media Asset',
      library: { type: mediaType },
      multiple: false,
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      $(targetSelector).val(attachment.url);
    });

    frame.open();
  });

  // Reusable multi-image selector
  function syncMultiIds($preview, $input) {
    const ids = [];
    $preview.find('.sabha-thumb').each(function () {
      ids.push($(this).data('id'));
    });
    $input.val(ids.join(','));
  }

  function openMultiPicker($preview, $input, title) {
    const frame = wp.media({
      title: title || 'Add Photos',
      library: { type: 'image' },
      multiple: true,
    });

    frame.on('select', function () {
      const selection = frame.state().get('selection');
      selection.map(function (attachment) {
        const json = attachment.toJSON();
        const thumbUrl = json.sizes && json.sizes.thumbnail ? json.sizes.thumbnail.url : json.url;
        if ($preview.find('.sabha-thumb[data-id="' + json.id + '"]').length === 0) {
          $preview.append(
            '<div class="sabha-thumb" data-id="' + json.id + '">' +
              '<img src="' + thumbUrl + '" />' +
              '<button type="button" class="sabha-remove-thumb" title="Remove">&times;</button>' +
            '</div>'
          );
        }
      });
      syncMultiIds($preview, $input);
    });

    frame.open();
  }

  $('#sabha-add-gallery-images').on('click', function (e) {
    e.preventDefault();
    openMultiPicker($('#sabha-gallery-preview'), $('#sabha_gallery_ids'), 'Add Photos to Gallery Album');
  });

  $(document).on('click', '.sabha-multi-upload-btn', function (e) {
    e.preventDefault();
    const $preview = $($(this).data('preview'));
    const $input = $($(this).data('input'));
    openMultiPicker($preview, $input, 'Add Multiple Images');
  });

  $(document).on('click', '.sabha-remove-thumb', function () {
    const $thumb = $(this).closest('.sabha-thumb');
    const $preview = $thumb.closest('.sabha-gallery-preview');
    const inputSelector = $preview.data('input') || '#sabha_gallery_ids';
    $thumb.remove();
    syncMultiIds($preview, $(inputSelector));
  });
});
