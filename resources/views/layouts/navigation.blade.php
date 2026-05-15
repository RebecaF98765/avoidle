<aside class="sidebar">
    <style>
        .sidebar{
            width: var(--sidebar-w);
            position: sticky;
            top: 0;
            height: 100vh;
            background: var(--panel);
            border-right: 1px solid var(--border);
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .brand{
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 10px 6px;
        }

        .badge{
            width: 38px;
            height: 38px;
            border-radius: 14px;
            background: linear-gradient(135deg, #111827, #334155);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            letter-spacing: .5px;
            box-shadow: var(--shadow2);
        }

        .brand-text{
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand-title{
            font-weight: 900;
            letter-spacing: .6px;
            line-height: 1;
        }

        .brand-sub{
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }

        .nav{
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 6px 4px;
        }

        .link{
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 12px;
            border-radius: 16px;
            text-decoration: none;
            color: #334155;
            font-weight: 700;
            transition: transform .15s ease, background .15s ease, box-shadow .15s ease;
        }

        .link:hover{
            background: #f1f5f9;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15,23,42,0.06);
        }

        .link.active{
            background: #eef2ff;
            border: 1px solid #e0e7ff;
        }

        .ico{
            width: 36px;
            height: 36px;
            border-radius: 14px;
            background: #f1f5f9;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .spacer{ flex: 1; }

        .userbox{
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 12px;
            background: #ffffff;
            box-shadow: var(--shadow2);
        }

        .userline{
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .user-meta{
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name{
            font-weight: 800;
            font-size: 13px;
        }

        .user-email{
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 180px;
        }

        .logout{
            display: inline-flex;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 12px;
            padding: 8px 10px;
            cursor: pointer;
            font-weight: 800;
        }

        .footer{
            font-size: 12px;
            color: var(--muted);
            padding: 0 10px 6px;
            font-weight: 600;
        }

        /* Mobile: sidebar a dalt com “dock” */
        @media (max-width: 980px){
            .sidebar{
                position: relative;
                width: 100%;
                height: auto;
                border-right: none;
                border-bottom: 1px solid var(--border);
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
            .nav{ flex-direction: row; flex-wrap: wrap; justify-content: flex-end; }
            .spacer{ display: none; }
            .userbox{ display: none; } /* per no carregar */
        }
    </style>

    <div class="brand">
        <div class="badge">A</div>
        <div class="brand-text">
            <div class="brand-title">Avoidle</div>
            <div class="brand-sub">Daily · Battle · Ranking</div>
        </div>
    </div>

    <nav class="nav">
        <a class="link {{ request()->is('daily') ? 'active' : '' }}" href="{{ route('daily.show') }}">
            <span class="ico">🟢</span> Daily
        </a>

        <a class="link" href="#">
            <span class="ico">⚔️</span> Battle
        </a>

        <a class="link" href="#">
            <span class="ico">🏆</span> Ranking
        </a>

        <a class="link" href="#">
            <span class="ico">⚙️</span> Settings
        </a>
    </nav>

    <div class="spacer"></div>

    <div class="userbox">
        <div class="userline">
            <div class="user-meta">
                <div class="user-name">{{ auth()->user()->name ?? 'Guest' }}</div>
                <div class="user-email">{{ auth()->user()->email ?? '—' }}</div>
            </div>

            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout" type="submit">⎋</button>
            </form>
            @endauth
        </div>
    </div>

    <div class="footer">
        Avoidle © {{ date('Y') }}
    </div>
</aside>