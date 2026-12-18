/**
 * お問い合わせフォーム
 * ・ハニーポット欄を、キーボード操作やブラウザの自動入力の対象から外す
 * ・reCAPTCHA v3 が有効なときは、送信のたびにトークンを取得して、隠し欄に入れる
 */
(function () {
  'use strict';

  var hp = document.querySelector('.cform__hp input');
  if (hp) {
    hp.setAttribute('tabindex', '-1');
    hp.setAttribute('autocomplete', 'off');
    // 読み上げ対象から外す。HTML に直接書くと、フォーカスできる欄を含む aria-hidden になり検証でエラーになるため、ここで付ける
    hp.closest('.cform__hp').setAttribute('aria-hidden', 'true');
  }

  var config = window.hkContact;
  var form = document.querySelector('.mw_wp_form form');
  var field = form && form.querySelector('input[name="recaptcha_token"]');
  if (!config || !config.siteKey || !window.grecaptcha || !form || !field) {
    return;
  }

  var ready = false;
  form.addEventListener('submit', function (event) {
    if (ready) {
      return; // トークンを入れたあとの、本来の送信
    }
    event.preventDefault();
    var submitter = event.submitter;

    function send() {
      ready = true;
      if (form.requestSubmit && submitter) {
        form.requestSubmit(submitter); // 押したボタン（確認／送信／戻る）の名前も一緒に送る
      } else {
        form.submit();
      }
    }

    window.grecaptcha.ready(function () {
      window.grecaptcha.execute(config.siteKey, { action: 'contact' }).then(function (token) {
        field.value = token;
        // 送信イベントの処理が終わってから送る（処理の途中だと、ブラウザが送信を無視する）
        setTimeout(send, 0);
      }, function () {
        setTimeout(send, 0);
      });
    });
  });
})();
