@extends('layouts.storefront')

@section('title', $page['title'].' | شهباز')
@section('description', $page['description'])
@section('page-type', 'info')

@section('page-styles')
<style>
    .info-page {
        width: min(calc(100% - 40px), 900px);
        margin: 0 auto;
        padding: 54px 0 84px;
    }

    .info-hero {
        padding: 30px;
        border: 1px solid var(--line);
        border-radius: var(--radius-lg);
        background:
            radial-gradient(circle at 10% 10%, rgb(183 165 138 / 15%), transparent 32%),
            linear-gradient(135deg, var(--white), var(--paper));
        box-shadow: var(--shadow-sm);
    }

    .info-eyebrow {
        margin: 0 0 8px;
        color: var(--olive-600);
        font-size: 12px;
        font-weight: 700;
    }

    .info-title {
        margin: 0;
        color: var(--olive-950);
        font-size: clamp(24px, 4vw, 36px);
        line-height: 1.5;
    }

    .info-intro {
        max-width: 680px;
        margin: 12px 0 0;
        color: var(--muted);
        font-size: 14px;
    }

    .info-sections {
        display: grid;
        gap: 16px;
        margin-top: 22px;
    }

    .info-section {
        padding: 24px 26px;
        border: 1px solid var(--line);
        border-radius: var(--radius-md);
        background: var(--white);
        box-shadow: var(--shadow-xs);
    }

    .info-section h2 {
        margin: 0 0 12px;
        color: var(--olive-800);
        font-size: 17px;
    }

    .info-section p,
    .info-section li {
        color: var(--text);
        font-size: 13px;
        line-height: 2.1;
    }

    .info-section p {
        margin: 8px 0 0;
    }

    .info-section ul,
    .info-section ol {
        display: grid;
        gap: 7px;
        margin: 10px 0 0;
        padding-right: 22px;
    }

    .info-contact {
        display: inline-flex;
        margin-top: 10px;
        color: var(--olive-700);
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    @media (max-width: 600px) {
        .info-page {
            width: min(calc(100% - 28px), 900px);
            padding: 30px 0 56px;
        }

        .info-hero {
            padding: 22px;
        }

        .info-section {
            padding: 20px;
        }
    }
</style>
@endsection

@section('content')
<div class="info-page">
    <header class="info-hero">
        <p class="info-eyebrow">راهنمای مشتریان شهباز</p>
        <h1 class="info-title">{{ $page['title'] }}</h1>
        <p class="info-intro">{{ $page['description'] }}</p>
    </header>

    <div class="info-sections">
        @foreach ($page['sections'] as $section)
            <section class="info-section">
                <h2>{{ $section['heading'] }}</h2>

                @foreach ($section['paragraphs'] ?? [] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

                @if (! empty($section['items']))
                    <ul>
                        @foreach ($section['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($section['heading'] === 'تماس با شهباز')
                    <a class="info-contact" href="tel:+989128543630">
                        تماس با فروشگاه
                    </a>
                @endif
            </section>
        @endforeach
    </div>
</div>
@endsection