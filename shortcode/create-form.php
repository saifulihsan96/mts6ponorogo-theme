<?php

class SimpleForm {
  private const ALLOWED_FILE_MIMES = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
  ];

  private static array $factories = [];

  private string $name;
  private string $action;
  private string $method;
  private bool $ajax = true;
  private string $ajaxAction = 'mts_submit_form';
  private string $postType = '';
  private array $postOptions = [];
  private string $successMessage = 'Data berhasil dikirim.';
  private $onSubmit = null;

  private array $fields = [];
  private array $values = [];
  private array $errors = [];
  private bool $isValid = false;

  public function __construct(string $name, string $action = '', string $method = 'POST') {
    $this->name   = $name;
    $this->action = $action;
    $this->method = strtoupper($method) === 'GET' ? 'GET' : 'POST';
  }

  public static function register(string $name, callable $factory): void {
    self::$factories[$name] = $factory;
  }

  public static function get(string $name): ?self {
    if (!isset(self::$factories[$name])) {
      return null;
    }

    $form = call_user_func(self::$factories[$name]);
    return $form instanceof self ? $form : null;
  }

  public function setAjax(bool $enabled = true): self {
    $this->ajax = $enabled;
    return $this;
  }

  public function setAjaxAction(string $ajaxAction): self {
    $this->ajaxAction = $ajaxAction;
    return $this;
  }

  public function setPostType(string $postType, array $options = []): self {
    $this->postType = $postType;
    $this->postOptions = array_merge([
      'title_field'   => '',
      'content_field' => '',
      'post_status'   => 'publish',
      'save_meta'     => true,
      'save_acf'      => true,
      'acf_map'       => [],
    ], $options);
    return $this;
  }

  public function setSuccessMessage(string $message): self {
    $this->successMessage = $message;
    return $this;
  }

  public function getSuccessMessage(): string {
    return $this->successMessage;
  }

  public function onSubmit(callable $callback): self {
    $this->onSubmit = $callback;
    return $this;
  }

  public function addField(string $key, array $config = []): self {
    $field = array_merge([
      'type'        => 'text',
      'label'       => ucfirst($key),
      'placeholder' => '',
      'required'    => false,
      'default'     => '',
      'rules'       => [],
      'acf'         => '',
      'min'         => '',
      'max'         => '',
      'max_size'    => 5 * 1024 * 1024,
      'max_length'  => 0,
    ], $config);

    if ((int) $field['max_length'] === 0) {
      $field['max_length'] = match ($field['type']) {
        'textarea'               => 2000,
        'text', 'email', 'tel'   => 255,
        default                  => 0,
      };
    }

    $rules = is_array($field['rules']) ? $field['rules'] : [];
    if (!empty($field['required']) && !in_array('required', $rules, true)) {
      array_unshift($rules, 'required');
    }
    if ($field['type'] === 'email' && !in_array('email', $rules, true)) {
      $rules[] = 'email';
    }
    if ($field['type'] === 'date' && !in_array('date', $rules, true)) {
      $rules[] = 'date';
    }
    if ($field['type'] === 'file' && !in_array('file', $rules, true)) {
      $rules[] = 'file';
    }
    $field['rules'] = array_values(array_unique($rules));

    $this->fields[$key] = $field;
    $this->values[$key] = $field['default'];
    return $this;
  }

  public function handleSubmit(): bool {
    $source = $this->method === 'GET' ? $_GET : $_POST;

    if ($this->method === 'POST' && strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
      return false;
    }

    if ($this->name === '' || ($source['_form_name'] ?? '') !== $this->name) {
      return false;
    }

    $this->errors = [];
    $this->isValid = false;

    foreach ($this->fields as $key => $field) {
      if ($field['type'] === 'file') {
        $this->validateFileField($key, $field);
        continue;
      }

      $raw = $source[$key] ?? '';
      $raw = is_string($raw) ? trim(wp_unslash($raw)) : '';

      $clean = match ($field['type']) {
        'textarea' => sanitize_textarea_field($raw),
        'email'    => sanitize_email($raw),
        default    => sanitize_text_field($raw),
      };

      $this->values[$key] = $clean;

      $maxLength = (int) ($field['max_length'] ?? 0);
      if ($maxLength > 0 && $clean !== '') {
        $len = function_exists('mb_strlen') ? mb_strlen($clean, 'UTF-8') : strlen($clean);
        if ($len > $maxLength) {
          $this->errors[$key] = $field['label'] . ' maksimal ' . $maxLength . ' karakter.';
          continue;
        }
      }

      foreach ($field['rules'] as $rule) {
        if ($rule === 'required' && $clean === '') {
          $this->errors[$key] = $field['label'] . ' wajib diisi.';
          break;
        }

        if ($rule === 'email' && $clean !== '' && !is_email($clean)) {
          $this->errors[$key] = 'Format ' . strtolower($field['label']) . ' tidak valid.';
          break;
        }

        if ($rule === 'phone' && $clean !== '') {
          $digitsOnly = preg_replace('/[^0-9+]/', '', $clean);
          if (strlen($digitsOnly) < 8 || strlen($digitsOnly) > 15) {
            $this->errors[$key] = 'Format ' . strtolower($field['label']) . ' tidak valid.';
            break;
          }
        }

        if ($rule === 'date' && $clean !== '') {
          $dateObj = DateTimeImmutable::createFromFormat('Y-m-d', $clean);
          if (!$dateObj || $dateObj->format('Y-m-d') !== $clean) {
            $this->errors[$key] = 'Format ' . strtolower($field['label']) . ' tidak valid.';
            break;
          }
          $minDate = (string) ($field['min'] ?? '');
          $maxDate = (string) ($field['max'] ?? '');
          if (($minDate !== '' && $clean < $minDate) || ($maxDate !== '' && $clean > $maxDate)) {
            $this->errors[$key] = $field['label'] . ' di luar rentang tanggal yang diizinkan.';
            break;
          }
        }
      }
    }

    $this->isValid = empty($this->errors);
    return $this->isValid;
  }

  private function validateFileField(string $key, array $field): void {
    $file       = $_FILES[$key] ?? null;
    $isRequired = in_array('required', $field['rules'], true);

    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
      $this->values[$key] = '';
      if ($isRequired) {
        $this->errors[$key] = $field['label'] . ' wajib diunggah.';
      }
      return;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
      $this->values[$key] = '';
      $this->errors[$key] = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        ? 'Ukuran ' . strtolower($field['label']) . ' melebihi batas unggahan.'
        : 'Gagal mengunggah ' . strtolower($field['label']) . '.';
      return;
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $name    = (string) ($file['name'] ?? '');
    $size    = (int) ($file['size'] ?? 0);
    $maxSize = (int) ($field['max_size'] ?? 0);

    if ($tmpName === '' || !file_exists($tmpName)) {
      $this->values[$key] = '';
      $this->errors[$key] = 'File ' . strtolower($field['label']) . ' tidak ditemukan.';
      return;
    }

    if ($maxSize > 0 && $size > $maxSize) {
      $maxMb = round($maxSize / (1024 * 1024), 1);
      $this->values[$key] = '';
      $this->errors[$key] = 'Ukuran ' . strtolower($field['label']) . ' maksimal ' . $maxMb . ' MB.';
      return;
    }

    $checked = wp_check_filetype_and_ext($tmpName, $name, self::ALLOWED_FILE_MIMES);
    $ext     = strtolower((string) ($checked['ext'] ?? ''));
    $type    = (string) ($checked['type'] ?? '');

    if ($ext === '' || $type === '' || !array_key_exists($ext, self::ALLOWED_FILE_MIMES)) {
      $this->values[$key] = '';
      $this->errors[$key] = 'Format ' . strtolower($field['label']) . ' harus PDF, JPG, JPEG, PNG, atau WEBP.';
      return;
    }

    $this->values[$key] = sanitize_file_name($name);
  }

  public function uploadFile(string $fieldKey, int $postId = 0): int|WP_Error {
    $file = $_FILES[$fieldKey] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
      return 0;
    }

    if (!function_exists('media_handle_upload')) {
      require_once ABSPATH . 'wp-admin/includes/file.php';
      require_once ABSPATH . 'wp-admin/includes/media.php';
      require_once ABSPATH . 'wp-admin/includes/image.php';
    }

    return media_handle_upload($fieldKey, $postId, [], [
      'test_form' => false,
      'mimes'     => self::ALLOWED_FILE_MIMES,
    ]);
  }

  public function processSubmission(): array|WP_Error {
    if ($this->onSubmit !== null) {
      $result = call_user_func($this->onSubmit, $this->values, $this);
      if (is_wp_error($result)) {
        return $result;
      }
      if (is_int($result)) {
        return ['post_id' => $result];
      }
      return is_array($result) ? $result : [];
    }

    if ($this->postType === '') {
      return [];
    }

    $titleField   = $this->postOptions['title_field'] ?? '';
    $contentField = $this->postOptions['content_field'] ?? '';

    $postTitle = '';
    if ($titleField !== '' && !empty($this->values[$titleField])) {
      $postTitle = $this->values[$titleField];
    } else {
      foreach ($this->values as $valKey => $val) {
        if (($this->fields[$valKey]['type'] ?? '') === 'file') {
          continue;
        }
        if ($val !== '') {
          $postTitle = $val;
          break;
        }
      }
    }

    if ($postTitle === '') {
      $postTitle = ucwords(str_replace(['_', '-'], ' ', $this->postType)) . ' - ' . wp_date('Y-m-d H:i');
    }

    $postContent = $contentField !== '' ? ($this->values[$contentField] ?? '') : '';

    $postId = wp_insert_post([
      'post_type'    => $this->postType,
      'post_title'   => $postTitle,
      'post_content' => $postContent,
      'post_status'  => $this->postOptions['post_status'] ?? 'publish',
    ], true);

    if (is_wp_error($postId)) {
      return $postId;
    }

    $saveResult = $this->savePostFields($postId);
    if (is_wp_error($saveResult)) {
      return $saveResult;
    }

    return ['post_id' => $postId];
  }

  private function savePostFields(int $postId): ?WP_Error {
    $saveAcf  = !empty($this->postOptions['save_acf']) && function_exists('update_field');
    $saveMeta = !empty($this->postOptions['save_meta']);
    $acfMap   = is_array($this->postOptions['acf_map'] ?? null) ? $this->postOptions['acf_map'] : [];
    $acfMeta  = $saveAcf ? $this->getPostTypeAcfFields($this->postType) : [];

    foreach ($this->values as $fieldKey => $value) {
      $fieldConfig = $this->fields[$fieldKey] ?? [];
      $acfTarget   = $fieldConfig['acf'] ?? '';
      if ($acfTarget === '' && isset($acfMap[$fieldKey])) {
        $acfTarget = (string) $acfMap[$fieldKey];
      }
      if ($acfTarget === '') {
        $acfTarget = $fieldKey;
      }

      $acfFieldInfo = $acfMeta[$acfTarget] ?? null;
      $acfFieldType = $acfFieldInfo['type'] ?? '';
      $saveValue    = $value;

      if (($fieldConfig['type'] ?? '') === 'file') {
        $attachmentId = $this->uploadFile($fieldKey, $postId);
        if (is_wp_error($attachmentId)) {
          return $attachmentId;
        }
        if ($attachmentId <= 0) {
          continue;
        }
        $fileUrl                 = (string) wp_get_attachment_url($attachmentId);
        $this->values[$fieldKey] = $fileUrl !== '' ? $fileUrl : $attachmentId;
        $saveValue               = in_array($acfFieldType, ['text', 'url'], true) ? $fileUrl : $attachmentId;
      } elseif ($acfFieldType === 'date_picker' && is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        $saveValue = str_replace('-', '', $value);
      }

      if ($saveAcf) {
        $selector = str_starts_with($acfTarget, 'field_')
          ? $acfTarget
          : ($acfFieldInfo['key'] ?? $acfTarget);
        update_field($selector, $saveValue, $postId);
      } elseif ($saveMeta) {
        update_post_meta($postId, $acfTarget, $saveValue);
      }
    }

    return null;
  }

  private function getPostTypeAcfFields(string $postType): array {
    if ($postType === '' || !function_exists('acf_get_field_groups') || !function_exists('acf_get_fields')) {
      return [];
    }

    $fieldsMap = [];
    $groups    = acf_get_field_groups(['post_type' => $postType]);

    foreach ($groups as $group) {
      $fields = acf_get_fields($group);
      if (!is_array($fields)) {
        continue;
      }
      foreach ($fields as $acfField) {
        if (!empty($acfField['name']) && !empty($acfField['key'])) {
          $fieldsMap[$acfField['name']] = [
            'key'  => $acfField['key'],
            'type' => $acfField['type'] ?? '',
          ];
        }
      }
    }

    return $fieldsMap;
  }

  public function isValid(): bool {
    return $this->isValid;
  }

  public function getValues(): array {
    return $this->values;
  }

  public function getErrors(): array {
    return $this->errors;
  }

  public function render(string $submitLabel = 'Kirim'): string {
    $formAction = $this->action !== '' ? $this->action : ($this->ajax ? admin_url('admin-ajax.php') : '');
    $hasFile    = false;
    foreach ($this->fields as $field) {
      if (($field['type'] ?? '') === 'file') {
        $hasFile = true;
        break;
      }
    }

    ob_start();
    ?>
    <form
      id="<?php echo esc_attr($this->name); ?>"
      action="<?php echo esc_url($formAction); ?>"
      method="<?php echo esc_attr($this->method); ?>"
      class="mts-form"
      data-ajax="<?php echo $this->ajax ? 'true' : 'false'; ?>"
      data-form-name="<?php echo esc_attr($this->name); ?>"
      <?php echo $hasFile ? 'enctype="multipart/form-data"' : ''; ?>
      <?php echo $this->ajax ? 'novalidate' : ''; ?>
    >
      <?php if ($this->ajax) : ?>
        <input type="hidden" name="action" value="<?php echo esc_attr($this->ajaxAction); ?>">
        <input type="hidden" name="_form_nonce" value="<?php echo esc_attr(wp_create_nonce('mts_form_' . $this->name)); ?>">
      <?php endif; ?>
      <input type="hidden" name="_form_name" value="<?php echo esc_attr($this->name); ?>">
      <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
        <label for="<?php echo esc_attr($this->name . '_hp'); ?>">Jangan diisi</label>
        <input type="text" id="<?php echo esc_attr($this->name . '_hp'); ?>" name="_form_hp" value="" tabindex="-1" autocomplete="off">
      </div>

      <div class="mts-form__notice" aria-live="polite" hidden></div>

      <?php foreach ($this->fields as $key => $field) :
        $val   = $this->values[$key] ?? '';
        $error = $this->errors[$key] ?? '';
        $id    = $this->name . '_' . $key;
        $fileImg = FTR_URI . '/assets/image/jpg.png';
        $pdfIcon = FTR_URI . '/assets/image/pdf.png';
      ?>
        <div
          class="mts-form__group<?php echo $error !== '' ? ' has-error' : ''; ?>"
          data-field="<?php echo esc_attr($key); ?>"
          data-label="<?php echo esc_attr($field['label']); ?>"
          data-rules="<?php echo esc_attr(wp_json_encode($field['rules'])); ?>"
          <?php if ($field['type'] === 'file' && !empty($field['max_size'])) : ?>
            data-max-size="<?php echo esc_attr((string) $field['max_size']); ?>"
          <?php endif; ?>
        >
          <label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($field['label']); ?></label>

          <?php if ($field['type'] === 'textarea') : ?>
            <textarea
              id="<?php echo esc_attr($id); ?>"
              name="<?php echo esc_attr($key); ?>"
              placeholder="<?php echo esc_attr($field['placeholder']); ?>"
              <?php if (!empty($field['max_length'])) : ?>maxlength="<?php echo esc_attr((string) (int) $field['max_length']); ?>"<?php endif; ?>
            ><?php echo esc_textarea($val); ?></textarea>
          <?php elseif ($field['type'] === 'file') : ?>
            <div
              class="upload-field"
              data-icon-default="<?php echo esc_url($fileImg); ?>"
              data-icon-pdf="<?php echo esc_url($pdfIcon ?? $fileImg); ?>"
            >
              <div class="result-upload" style="display: none;">
                <div class="show-upload">
                  <div class="type-file">
                    <img src="<?php echo esc_url($fileImg); ?>" alt="" />
                  </div>
                  <div class="name-file">
                    <h4>name_file.jpg</h4>
                    <p>10 kb</p>
                  </div>
                  <button type="button" class="remove-upload" aria-label="Close">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      aria-hidden="true"
                    >
                      <path d="M18 6 6 18" />
                      <path d="m6 6 12 12" />
                    </svg>
                  </button>
                </div>

                <div class="loading">
                  <div class="progress" style="width: 0%;"></div>
                </div>
              </div>

              <div class="file-wrapper" id="dropzone-<?php echo esc_attr($id); ?>">
                <h4>Drag &amp; Drop or Choose file to upload</h4>
                <p>Supported formats: pdf, jpg, jpeg, png, webp</p>
                <span class="file-name" aria-live="polite"></span>
                <input
                  type="file"
                  id="<?php echo esc_attr($id); ?>"
                  name="<?php echo esc_attr($key); ?>"
                  accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                >
              </div>
            </div>
          <?php else : ?>
            <input
              type="<?php echo esc_attr($field['type']); ?>"
              id="<?php echo esc_attr($id); ?>"
              name="<?php echo esc_attr($key); ?>"
              value="<?php echo esc_attr($val); ?>"
              placeholder="<?php echo esc_attr($field['placeholder']); ?>"
              <?php if (!empty($field['max_length'])) : ?>maxlength="<?php echo esc_attr((string) (int) $field['max_length']); ?>"<?php endif; ?>
              <?php if ($field['min'] !== '') : ?>min="<?php echo esc_attr((string) $field['min']); ?>"<?php endif; ?>
              <?php if ($field['max'] !== '') : ?>max="<?php echo esc_attr((string) $field['max']); ?>"<?php endif; ?>
            >
          <?php endif; ?>

          <?php if ($error !== '') : ?>
            <span class="mts-form__error"><?php echo esc_html($error); ?></span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

      <button
        type="submit"
        class="mts-form__submit"
        data-label="<?php echo esc_attr($submitLabel); ?>"
      ><?php echo esc_html($submitLabel); ?></button>
    </form>
    <?php
    return ob_get_clean();
  }
}

function create_form(string $name, string $action = '', string $method = 'POST'): SimpleForm {
  return new SimpleForm($name, $action, $method);
}

function register_form(string $name, callable $factory): void {
  SimpleForm::register($name, $factory);
}

function get_form(string $name): ?SimpleForm {
  return SimpleForm::get($name);
}

function mts_check_rate_limit(string $scope, int $maxRequests = 10, int $windowSeconds = 300): bool {
  if (!function_exists('get_transient') || !function_exists('set_transient')) {
    return true;
  }

  $ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  $key = 'mts_rl_' . md5($scope . '|' . $ip);
  $hit = (int) get_transient($key);

  if ($hit >= $maxRequests) {
    return false;
  }

  set_transient($key, $hit + 1, $windowSeconds);
  return true;
}

add_action('wp_ajax_mts_submit_form', 'mts_handle_ajax_form_submit');
add_action('wp_ajax_nopriv_mts_submit_form', 'mts_handle_ajax_form_submit');

function mts_handle_ajax_form_submit(): void {
  $formName = isset($_POST['_form_name']) ? sanitize_text_field(wp_unslash($_POST['_form_name'])) : '';
  $form     = SimpleForm::get($formName);

  if (!$form) {
    wp_send_json_error(['message' => 'Form tidak ditemukan.'], 404);
  }

  if (!check_ajax_referer('mts_form_' . $formName, '_form_nonce', false)) {
    wp_send_json_error(['message' => 'Sesi form tidak valid. Silakan muat ulang halaman.'], 403);
  }

  if (!empty($_POST['_form_hp'])) {
    wp_send_json_error(['message' => 'Permintaan ditolak.'], 403);
  }

  if (!mts_check_rate_limit('form_' . $formName, 10, 300)) {
    wp_send_json_error(['message' => 'Terlalu banyak percobaan. Silakan tunggu beberapa menit.'], 429);
  }

  if (!$form->handleSubmit()) {
    wp_send_json_error([
      'message' => 'Mohon periksa kembali isian form.',
      'errors'  => $form->getErrors(),
    ], 422);
  }

  $result = $form->processSubmission();
  if (is_wp_error($result)) {
    wp_send_json_error([
      'message' => $result->get_error_message(),
    ], 500);
  }

  wp_send_json_success(array_merge([
    'message' => $form->getSuccessMessage(),
    'data'    => $form->getValues(),
  ], $result));
}