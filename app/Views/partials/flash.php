<?php
$flashTypes = [
    'success' => ['msg' => session()->getFlashdata('success') ?? session()->getFlashdata('status'), 'timeout' => 3000],
    'error'   => ['msg' => session()->getFlashdata('error'),   'timeout' => 3000],
];
?>

<style>
  .flash-container { margin-bottom: 16px; }
  .flash-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 14px;
    margin-bottom: 8px;
    transition: opacity 0.25s ease;
  }
  .flash-success { background: #e6f4ea; color: #137333; border: 1px solid #ceead6; }
  .flash-error   { background: #fce8e6; color: #c5221f; border: 1px solid #fad2cf; }
  .flash-close {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    color: inherit;
    padding: 0 4px;
  }
</style>

<div class="flash-container">
  <?php foreach ($flashTypes as $type => $data): ?>
    <?php if (!empty($data['msg'])): ?>
      <div class="flash-box flash-<?= $type ?>" data-timeout="<?= $data['timeout'] ?>" role="alert">
        <span><?= esc($data['msg']) ?></span>
        <button type="button" class="flash-close" aria-label="Close">&times;</button>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>

<script>
  document.querySelectorAll('.flash-box').forEach((box) => {
    const closeBtn = box.querySelector('.flash-close');
    const timeout = parseInt(box.dataset.timeout, 10);
    let timerId;

    const dismiss = () => {
      box.style.opacity = '0';
      setTimeout(() => box.remove(), 250);
    };

    const startTimer = () => {
      if (timeout > 0) timerId = setTimeout(dismiss, timeout);
    };

    closeBtn.addEventListener('click', dismiss);
    box.addEventListener('mouseenter', () => clearTimeout(timerId));
    box.addEventListener('mouseleave', startTimer);

    startTimer();
  });
</script>
