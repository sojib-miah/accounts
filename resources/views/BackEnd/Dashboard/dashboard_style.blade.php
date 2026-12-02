<style>
    .dashboard-header {
        padding: 20px 24px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
    }

    .header-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef4ff;
        color: #0d6efd;
        border-radius: 14px;
        font-size: 23px;
    }

    .package-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 7px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    h4 {
        margin-bottom: 0;
    }

    .section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card {
        border-radius: 5px;
        padding: 10px;
        border: 1px solid rgba(0, 0, 0, .04);
        transition: all .25s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, .09);
    }

    .stat-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-title {
        display: block;
        font-size: 14px;
        font-weight: 600;
    }

    .stat-card h3 {
        font-size: 23px;
        font-weight: 700;
        margin: 0;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .sales-card {
        background: #eaf7ef;
        color: #176b3a;
    }

    .sales-card .stat-icon {
        background: #ccebd8;
        color: #198754;
    }

    .purchase-card {
        background: #fff1ed;
        color: #a33a28;
    }

    .purchase-card .stat-icon {
        background: #ffdcd4;
        color: #dc3545;
    }

    .received-card {
        background: #eaf4ff;
        color: #175ea8;
    }

    .received-card .stat-icon {
        background: #d2e7ff;
        color: #0d6efd;
    }

    .paid-card {
        background: #fff8df;
        color: #8a6900;
    }

    .paid-card .stat-icon {
        background: #ffefb2;
        color: #ffc107;
    }

    .expense-card {
        background: #fcecef;
        color: #a12b3d;
    }

    .expense-card .stat-icon {
        background: #f7d3da;
        color: #dc3545;
    }

    .profit-card {
        background: #e9f8f4;
        color: #087f5b;
    }

    .profit-card .stat-icon {
        background: #ccefe5;
        color: #20c997;
    }

    .receivable-card {
        background: #eef1ff;
        color: #3f51b5;
    }

    .receivable-card .stat-icon {
        background: #dfe3ff;
        color: #4c63d2;
    }

    .payable-card {
        background: #f5edff;
        color: #7139a8;
    }

    .payable-card .stat-icon {
        background: #eadcff;
        color: #6f42c1;
    }

    .small-stat {
        padding: 10px;
        border-radius: 5px;
        border: 1px solid rgba(0, 0, 0, .05);
        transition: .25s;
    }

    .small-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, .07);
    }

    .small-stat span {
        color: #6c757d;
        font-size: 13px;
    }

    .small-stat h4 {
        font-size: 24px;
        font-weight: 700;
        margin: 2px 0 0;
    }

    .small-stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
    }

    .customer-stat {
        background: #eefaf3;
    }

    .customer-stat .small-stat-icon {
        background: #d5f2df;
        color: #198754;
    }

    .supplier-stat {
        background: #fff0ed;
    }

    .supplier-stat .small-stat-icon {
        background: #ffdcd4;
        color: #dc3545;
    }

    .branch-stat {
        background: #edf5ff;
    }

    .branch-stat .small-stat-icon {
        background: #d6e8ff;
        color: #0d6efd;
    }

    .account-stat {
        background: #f4efff;
    }

    .account-stat .small-stat-icon {
        background: #e6dbff;
        color: #6f42c1;
    }

    .account-total-card,
    .account-credit-card,
    .account-debit-card {
        padding: 10px;
        border-radius: 5px;
        height: 100%;
    }

    .account-total-card {
        background: #edf5ff;
        color: #1459a6;
    }

    .account-credit-card {
        background: #eaf8ef;
        color: #16723b;
    }

    .account-debit-card {
        background: #fff0f0;
        color: #b02a37;
    }

    .account-total-card span,
    .account-credit-card span,
    .account-debit-card span {
        font-size: 14px;
        opacity: .8;
    }

    .account-big-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .7);
        font-size: 22px;
    }

    .dashboard-panel {
        border: 1px;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .04);
        overflow: hidden;
    }

    .dashboard-panel .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid;
    }

    .dashboard-panel .table th {
        font-size: 13px;
        font-weight: 600;
        color: #6c757d;
        white-space: nowrap;
    }

    .dashboard-panel .table td {
        font-size: 13px;
    }

    .progress {
        height: 7px;
        border-radius: 20px;
        background: #f0f1f3;
    }

    .progress-bar {
        border-radius: 20px;
    }

    @media (max-width: 767px) {
        .dashboard-header {
            padding: 15px;
        }

        .dashboard-header .col-md-5 .d-flex {
            justify-content: flex-start !important;
            flex-wrap: wrap;
        }

        .stat-card h3 {
            font-size: 20px;
        }

        .account-total-card h2,
        .account-credit-card h2,
        .account-debit-card h2 {
            font-size: 21px;
        }
    }

    .package-expiry-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        width: 390px;
        max-width: calc(100% - 30px);
        background: #fff8e5;
        border: 1px solid #ffe08a;
        border-left: 5px solid #f0ad1c;
        border-radius: 12px;
        padding: 20px 40px 20px 18px;
        z-index: 99999;
        display: flex;
        align-items: flex-start;
        animation: expirySlideIn .4s ease;
    }

    .expiry-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        background: #ffe8a3;
        color: #bd8500;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .package-expiry-alert strong {
        font-size: 14px;
    }

    .package-expiry-alert span {
        font-size: 13px;
        color: #555;
    }

    .expiry-close {
        position: absolute;
        top: 12px;
        right: 12px;
    }

    @keyframes expirySlideIn {
        from {
            opacity: 0;
            transform: translateX(30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @media (max-width: 576px) {
        .package-expiry-alert {
            top: 10px;
            right: 10px;
            width: calc(100% - 20px);
        }
    }
</style>
