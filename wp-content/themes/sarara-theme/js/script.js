/**
 * Sarara Theme - メインJavaScript
 *
 * @package Sarara_Theme
 */

(function($) {
  'use strict';

  // DOM読み込み完了後に実行
  $(document).ready(function() {

    // ========================================
    // 言語切り替え
    // ========================================
    
    // ドロップダウンの開閉
    $('.lang-toggle').on('click', function(e) {
      e.stopPropagation();
      $('.language-switcher').toggleClass('active');
    });

    // 言語選択
    $('.lang-option').on('click', function(e) {
      e.stopPropagation();
      var selectedLang = $(this).data('lang');
      var currentLang = localStorage.getItem('selectedLanguage') || 'ja';
      
      // 同じ言語を選択した場合は何もしない
      if (selectedLang === currentLang) {
        $('.language-switcher').removeClass('active');
        return;
      }
      
      // ローカルストレージに保存
      localStorage.setItem('selectedLanguage', selectedLang);
      
      // ページをリロードして言語を適用
      location.reload();
    });

    // ドロップダウン外をクリックで閉じる
    $(document).on('click', function(e) {
      if (!$(e.target).closest('.language-switcher').length) {
        $('.language-switcher').removeClass('active');
      }
    });

    // ページ読み込み時に保存された言語を復元・適用
    var savedLang = localStorage.getItem('selectedLanguage') || 'ja';
    
    // 選択中の言語をハイライト
    $('.lang-option[data-lang="' + savedLang + '"]').addClass('active');
    $('.lang-option').not('[data-lang="' + savedLang + '"]').removeClass('active');
    
    // 言語に応じてコンテンツを表示
    applyLanguage(savedLang);

    // 言語適用関数
    function applyLanguage(lang) {
      // 言語データ
      var translations = {
        'ja': {
          'reserve': 'ご予約はこちら',
          'about': '当店について',
          'plan': '体験の流れ',
          'access': 'アクセス',
          'news': 'お知らせ',
          'company': '運営会社',
          'privacy': 'プライバシーポリシー',
          'privacyBack': '前の画面に戻る',
        },
        'en': {
          'reserve': 'Reservation',
          'about': 'About Us',
          'plan': 'Experience Flow',
          'access': 'Access',
          'news': 'News',
          'company': 'Company',
          'privacy': 'Privacy Policy',
          'privacyBack': 'Back',
        },
        'zh-tw': {
          'reserve': '預約',
          'about': '關於我們',
          'plan': '體驗流程',
          'access': '交通資訊',
          'news': '最新消息',
          'company': '營運公司',
          'privacy': '隱私政策',
          'privacyBack': '返回上一頁',
        },
        'zh-cn': {
          'reserve': '预约',
          'about': '关于我们',
          'plan': '体验流程',
          'access': '交通信息',
          'news': '最新消息',
          'company': '运营公司',
          'privacy': '隐私政策',
          'privacyBack': '返回上一页',
        },
        'ko': {
          'reserve': '예약',
          'about': '소개',
          'plan': '체험 순서',
          'access': '오시는 길',
          'news': '소식',
          'company': '운영회사',
          'privacy': '개인정보처리방침',
          'privacyBack': '이전 화면',
        }
      };

      var t = translations[lang];
      
      // メニューテキストの更新
      $('.nav-menu li').each(function(index) {
        var $link = $(this).find('a');
        var href = $link.attr('href');
        
        if (href === '#about') {
          $link.text(t.about);
        } else if (href === '#plan') {
          $link.text(t.plan);
        } else if (href === '#access') {
          $link.text(t.access);
        } else if (href === '#news') {
          $link.text(t.news);
        }
      });

      // 予約ボタンの更新（ヘッダー・フッターのスクロール用のみ。LP 内の予約フォーム CTA は除外）
      $('.site-header .reserve-button, .site-footer .reserve-button').text(t.reserve);

      // フッターリンクの更新
      $('.footer__links a').each(function() {
        var href = $(this).attr('href');
        if (href.indexOf('landmark3473.co.jp') !== -1) {
          $(this).text(t.company);
        } else if ($(this).hasClass('sarara-privacy-policy-link')) {
          $(this).text(t.privacy);
        }
      });

      // フッターメニューの更新
      $('.footer-menu li').each(function(index) {
        var $link = $(this).find('a');
        var href = $link.attr('href');
        
        if (href === '#about') {
          $link.text(t.about);
        } else if (href === '#plan') {
          $link.text(t.plan);
        } else if (href === '#access') {
          $link.text(t.access);
        } else if (href === '#news') {
          $link.text(t.news);
        }
      });

      if (typeof t.privacyBack === 'string') {
        $('.js-privacy-back').text(t.privacyBack);
      }
    }

    // ========================================
    // ハンバーガーメニュー
    // ========================================
    $('#js-hamburger').on('click', function() {
      $(this).toggleClass('active');
      $('.header__nav').toggleClass('active');
      $('body').toggleClass('menu-open');
    });

    // メニュー外をクリックで閉じる
    $(document).on('click', function(e) {
      if (!$(e.target).closest('.header__nav, #js-hamburger').length) {
        $('#js-hamburger').removeClass('active');
        $('.header__nav').removeClass('active');
        $('body').removeClass('menu-open');
      }
    });

    // ========================================
    // メインビジュアルスライダー
    // ========================================
    if ($('.top-slider').length) {
      new Swiper('.top-slider', {
        loop: true,
        effect: 'fade',
        autoplay: {
          delay: 5000,
          disableOnInteraction: false,
        },
        speed: 2000,
        fadeEffect: {
          crossFade: true
        },
      });
    }

    // ========================================
    // スクロールアニメーション（フェードイン）
    // ========================================
    function fadeInOnScroll() {
      $('.fadein').each(function() {
        var elementTop = $(this).offset().top;
        var windowBottom = $(window).scrollTop() + $(window).height();
        
        if (elementTop < windowBottom - 100) {
          $(this).addClass('active');
        }
      });
    }

    // 初回実行
    fadeInOnScroll();

    // スクロール時に実行
    $(window).on('scroll', function() {
      fadeInOnScroll();
    });

    // ========================================
    // ヘッダーのスクロール時の挙動
    // ========================================
    var header = $('.site-header');
    var scrollPos = 0;

    $(window).on('scroll', function() {
      var currentScrollPos = $(this).scrollTop();

      if (currentScrollPos > 100) {
        header.addClass('scrolled');
      } else {
        header.removeClass('scrolled');
      }

      scrollPos = currentScrollPos;
    });

    // ========================================
    // スムーススクロール
    // ========================================
    $('a[href^="#"]').on('click', function(e) {
      var href = $(this).attr('href');
      var target = $(href === '#' || href === '' ? 'html' : href);
      
      if (target.length) {
        e.preventDefault();
        var position = target.offset().top - 80; // ヘッダーの高さ分調整
        
        $('html, body').animate({
          scrollTop: position
        }, 600, 'swing');

        // メニューを閉じる
        $('#js-hamburger').removeClass('active');
        $('.header__nav').removeClass('active');
        $('body').removeClass('menu-open');
      }
    });

    // ========================================
    // ページトップへ戻るボタン（オプション）
    // ========================================
    if ($('.pagetop').length) {
      var pagetop = $('.pagetop');
      pagetop.hide();

      $(window).on('scroll', function() {
        if ($(this).scrollTop() > 300) {
          pagetop.fadeIn();
        } else {
          pagetop.fadeOut();
        }
      });

      pagetop.on('click', function() {
        $('html, body').animate({
          scrollTop: 0
        }, 600);
        return false;
      });
    }

    // ========================================
    // プライバシーポリシーページ：前の画面に戻る
    // ========================================
    $(document).on('click', '.js-privacy-back', function() {
      var fb = $(this).data('fallback-url');
      if (typeof window.history !== 'undefined' && window.history.length > 1) {
        window.history.back();
        return;
      }
      if (fb) {
        window.location.href = String(fb);
      } else {
        window.location.href = '/';
      }
    });

  });

})(jQuery);
