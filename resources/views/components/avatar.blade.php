@props(['user', 'size' => 'w-10 h-10'])
@php
    // Fallback headshots pulled from the Octavia design mockups
    // (designs/*/code.html) for users without an uploaded avatar_path —
    // deterministic per user so the same person always renders the same
    // placeholder instead of a different stock photo on every request.
    $pool = [
        'https://lh3.googleusercontent.com/aida-public/AB6AXuA4AdmGiDMBED44Sim7-09athj1UUCS_cMSCtZF0-_bTGpJxzlOaV30uFRyck5kWKkO4W7FFlnGDzy2QwnLiik8mwMSllhztVGkV5f_oMnS6IeQCcs-znatbn-rxFCROo6GI4jUENUUhfL_r4vrEwB3OrbX02svV1JFQ7LsScyEUUzXSgCyvCTbdMypyJM_gh6X6ydO3wIjjUkcuiQtgs-EyPjezeUKxvchzNXs9BjZxwvTwwCfigyd',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuA4NLu4InuESENjxnXQmXXkv_ZzShWcMkIPNjl8vWPQBjPD9Zo2G0e_F4ZT3jaD8GTHHNDx-uSr8K9xo-3MBzd6cfgnn220DWdk3BDQsgpyvMIfCBVIOz21J3VsgFav0ZeYaFkGirGRq3AFOtkkv1Sv1qh7Oine-iYlCTGhoMgCVy4luQTKFRH5y8HsFOfPjsiX5E6FryeifB_aFOGe8Rge2FRj-C1updBpK1yH-GxgkRv9wSidK9oX',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuAIWf4IQqVbE8XCk8x3pHuNGJqxiexMgj62o-Qc8RaW6PhcRrCbhIK4ZlCatIps5DbtcEiwsbPhtTXwzvqKv_4ekkLDP3WZoU3IbAqfuTkFjSxZNtvGFPEMLXN9fhZRy3gwD9vdhsQiGEmkW5fPLcttt7tQLRX_fx47xi5yOefcYNgLK3LTrHdDplCmA4Zek31v2ZntHtWPh6sStsU6WrNkwpx54VjUCtUCvTaOTsDullFuZmBtJhvK',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuATYCqsX3haxZCzplWEvBVWpGlIobzTLFKbOAzrSfsdGvAzZN1fpSgXaLhqxmGriS5UV86_JmsvkV3DQUIsSKch9DMt5j1oyPBkZrAsVQmnkq4GFcyT2-Zt76T7r0YIrIEhUXbzpcB6o8iHk1p6AeuEzqt1o1KFsz4_m31L2mctQMMJTl3q2MHnoywSFRQk67c9AZfAUGAIwf8TIHE5u6FIyLZZzId9EUgc2aiCei0aYePdmuTlXM9u',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuAU-rEJsocvS_xq9KPNquPDUBzxNdDf8dzoCpACjsslw0ACB9ikiASWnaJl82OE9aLAQCSQ72193_WXdJ4wpvyt2xrrtw0dXyTf8xjnmxkJE4F3Z9jPL1fO6VIxZgzcxjOAfPaZ4EH263bgEckgwCBed6EN5po7JEz-TPF0h49QXWisMr8VLnGq9xcoNBtLwhPEY5CFEYBVHouXmgJXT9d1mZOWIXOwUJ_WekWG1SlFRQhvz8bRLWNG',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuAUXpkHfsCGmq2KDqJr2PMx4nJgc7xJUXm803-brf-nv0WwHlvn-hOtGMZlYFNL-0-_2ZX8LT7U_dSSviNUfspffHCa9jHQrL5yvjxdbkMVVdvXcIPdq9qXqxNLKQDAsQ5Tiu5Gq5WWVVkj2TfV2X5AC6Bj-CwMEf4C_MP8MWuX7n-OxzDUQt28I2wKQ1JtHhIbYezenc_EfP9lDUNzxI2L40AO1FEtLtRg4KNUGAqow5WIVrpLx7bm',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuA_NXa1EbhlbTkiDr4TLnXgw9MtF-DJQdD1G-puyLOQrgYsN3qAcaAHYmSQKo_Hi-juMClor7WffHg6_Ec-8VFVv_WjIIi-KuMVsegHvdZp_k7txxBNdGdH6sY-VwARfEy6tuIZDxbEmH9eh6fPwOdGQjyB_-RiFPcskNO2KeyApQ8LaKGQCjZZlSSTsuXFGNTDNAINGjNymB5w4tthrJIrkpIyMdDsiWZlYRJbj9Shk-gLdPhm6Vcc',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuAcJvGVpLqjSKD6CRUrwq9oihJJ2Tf9Ud-xn6EgS6sZvQfdLu8uKKVM4zUt0ydJVhl4iZeic8cDotEOVlp_ZrxmccBIPR62RReIa00rJc3fumtooWZ40q13UgawrsjZm6LkiT6XEs645bcXo_O7vEjP7AvQT2S30rmvEEe5HeddXOoMuxyKSnA3Zr7FSSliwX-i6C--l4_TyJt3YZ2XnByWu4WZwSCd6csV4ibv9hni4VnGSPR-LEhe',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuB4ZRo4LSfeyjoFusoom4rca0YCSFiPJ_u8YphbygGHp5Pcnlkw0Zg6S1k6LQavxsRba_T02dOl2T0leBInpj8fmryzo69mapcPajl5f0VEYERgQbpyyf5Fhr_TBgWr1JDlcplDKq0RdfinFuBRHEA5RR6jAu0DPfu2LrUcLpyzPivLweOnIpDGDf0NTUNSyS8alQ_cM7cJscUtY-Kt7cfGAmoLir9EYwUXRn11-aB30Hj0mBbo7jQQ',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuB4ZRo4LSfeyjoFusoom4rca0YCSFiPJ_u8YphbygGHp5Pcnlkw0Zg6S1k6LQavxsRba_T02dOl2T0leBInpj8fmryzo69mapcPajl5f0VEYERgQbpyyf5Fhr_TBgWr1JDlcplDKq0RdfinFuBRHEA5RR6jAu0DPfu2LrUcLpyzPivLweOnIpDGDf0NTUNSyS8alQ_cM7cJscUtY-Kt7cfGAmoLir9EYwUXRn11-aB30Hj0mBbo7jQQ',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBHzGDFsliFRpeqbLfYA4YL5TsFpHv2gxuGMibYwh-5qiyfopE1O0KOYgZwRKnjCvbSOQRvS61RVMbwxTC8vtUeWrw4VABr9vwaLGcFMiOh22YD_P-pTDcmfxRqq8eAbOuT4P9kAFGlIhdHNkpdcqX95fxIb2ye_hUNMYXxONUSmXRtFYjih_UlOXnXJdUeKB03fs9XrpH4-uufUAWA6S9JtHvaHgtFHWqI--epqZSor1CAppbRkug8',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBLAhe70j9Yg5VdNGskp1bSCYMIvDW_3X3T-6f9Hk5npRnclOLeLGqmbDQKCLMLot0znVLEF4KGg7XDzWle1DEihTNy3GGdfD2KL2HOpHcRN5NFtcTwF6BLavdudpiu0QVmwtQL8D0OGPyWTt5tfmGdJdSLa5pjBZAwwvY_9MNmr-H5cTgTZBpZ0k62PnWJpVVPkW92smEs2gBL73EDfG4WD0pezBKRxt_YUzWCTMxNupbyQL658JDJ',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBcjiCFtPHwIPSm8_7UyLCRLlrCPXZ30FQqmM0cr4laHB7KRdVdyEjOH_vuD-ceN5-SjkmgkresNwAFd_p4EVW-rYmz0eVOfr0A8fPQOIrtQf3H-7cDOkthNHdCPV4pQTd--jNkRvc0WVTUdzDrDpM6zvElUG6QhtBJLI_Wmrv_m9YZkQelIgoXVKL1Di3nYgQ22VbxoubPvfXkDC9PoR9rojF3_okVmFhLh8UklrSTCVjvbLNP5piO',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBdBSTAjP7BJOyFnAhby4jSx5Y8pT8a1LV7-gWbvrIxiETfRS5ylBcMYEeyjL4GbdQzglTcQrmibZv_3mCJhvaU3QUUv0rL_x-ih8Qt7oFCVlwkju6sG88knhCbIGHUEYTv8HN41Yd44Y-UB-QPQOsgSwDpNR2r2CXfgwl0gXkuDDIj_qKgOfSQXQkX-qGUT5PnwuU-fpPQ1bi8EhrgM-TglyshlMsb2yoJpLSW7ERaYKc-vEWOoBbS',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBkq6mnQvMe9hwYFzT2q3-poecpqQWHIsWzlZxL4LTvpabXM_slJgs43id4pRKoNWvahWIvp6ad2C5yhfIolKkIlsCQBFsX2UkZyXj6Sw-SRByieK2K2zySGHaEsSCTveP2Gsb29BxRQGIx4Q04_kz9XMHxuQempuygeM6uaTVySzjB3HLLY0p3Z5oJHRS_LpvYWfp44oyS5fIF-uN7Ur8Hhp_M9mFBgju01acBNXQB4Ivk8qPIqXU6',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuBlnlzF5XOsloNaVitkecQ7x7HJL_5HCBs48QbCNBCvG_A2iTZ6efp_Pd_MYBLs0ef5aEyRJ43b0XgsUJ8PACwor5kOlSM-yFsTcCb7Z2S9xbzdNR4clxf6iaADSm26uIRRt1SkleWeWt9K4H8oKzZ2KyBbFykU1U5-dSjVo1HgzjBpozAQHrAuBto63DBnzxnWfJYIwmTMn2IP0b9UPJqQqY_vDSotdA424pEaYU_PjHpvxH_R_1sH',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuC8lLt3vXsn99Ev3cwIvs7biZ4uz-UiSj5n1o2EW41DaUk3aPp4I9BswQHIQzEN6hZP8nJkdj4QxlyTWPFAw1N3T1rmpnrdSZyn8z903AcoeacCP4sHhGb3-nqIYL59MYE6yLpcADUK112YLalPs4JKcNiEh3ANak98z7P_bwfCiXnF0EtxL52yCoXoK9U_73YlWDvv2U9_oSNAuYZF7Y24RJJoA9TQ5mx8Kh0iHgdgg3UMThFMzPcf',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCAioaEi2Y6S9mqbmh2awbAE4Lpi--PbVpKdV-rI3Nsv0INh0r-KX5lWxHbUx6TNi30Yt4E9QeoFthOmReBKZLJAhVyVaR1OfgI5QAPKcbXacy7arDmTdBjVO0phExbGciFVyyMkeuuY1UmAeKwB6DYbtPMILcK6cw5f8xXgxlC7Cfb6F43Hr4q8K_wFeyZmHRLAhNSwZ1p_V45zzDXsL6c1o91liREKmCuqdLbKX7lHQUGLXnLNXqA',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCRGZjWuFmy-0EnE4tJwf_clb6kuxoHtNA4lb0UxGWitYnAiO9i2hgYJvvcJuqX5L9ECPZ-K4NhnNg9Gw6UiUhdpxfWqLtmxSY8vCBmOBnxiyNyeAJNjJnBsiKSRhvKFAnf9HCg_gLk_Mfv7shsIGytMd2YFqttO1V2jcOJ50_R2m-jGFckvnJJMqdlBhKSzMOtge62TPAo4SyzPEC1nY4CGG7k_HNIWYyxKgEVrRDHQtLPe3_8rfjs',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCUslBCYmDeUAAR6TCFng3_sDTe5VMMN_syGLrARDJm7TEiUfqPAOt8QuOMTsHqDbfYlq2Bq2Ot4ukTUTuLQi__mjdGKV5iP0UBS0stoT484IHGz-4BK4h9pcLyVd2Eyk2HLfIrDlMo1VJF1Pb4rfU2w5JyoDbvkqBUixcf2Ob2oKbtfiSyZAf8bSNkMapr1YehWfsIH4KaRwAtBDEI0jg3PWUHtBsWq9T7grTvKKCc7mOHWFWdzu9U',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCfX_JJo4xMND1uGdv1-D6NdyYcOwU5kTOOcBE2Qb3xOFQ0DZx7y1qwg38ETU5j47wir4_IEiG5YoFGS3L5L-VxVZltOuisRaWhItdOigff5C5WyFHyHm62LHp05ukk9eZrewISt_sfCXqFY-LUAxkD4AtI_3B0zy1o5-IGwEBBfWtq0TFeLDMEBTFUuYG_eI4ASA-5a1It40r1VA9BBS9o_8UID31Mzo6S3kDmJx3PSlgtcR6p8EXR',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuCpezaqgqpnDXGZEf10b95N8p42RP4LZaALwy4QkdIWJ-qAo-Lfnu837PhtF0ZneVilq4lLfC5-7rGgaH60RF5Oj_KfyPNJ0y52Lyqkq6yNQk0pl82vT3-vrFUdRuwfnNRPTEwQ00TSq3QIMS4Ko3bNGkdMSh0aUv-r8H0yOz_EG9restnjYKrQuQXIA48vIIHp3jrtiW0c6pCc-s2lfQoIj0NVs0Xk9baW5NWjUy-J3UChwAP72K5s',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuD8hyUotTHGoz0GmKN2G0szYiiPHEdRf6-GS6QfN6xt3s3Eo4ckOT1fhf42CTO52NAo_cxnUZzDS9PQObNNwl4rbEis-gN0Zsh_RRv6SLEjOWZK8ZGhBjfciqA_zCQNHx1gdM2C0Z-WotjYdb516hfd-ImgkOHAt82G6WZb5B7bNn0rzyPOYZJ-kgCpf85bOYiHvP0y7ShyJjRafepZ50QtnA_JcOVkpBuLHORWfg9s_LXxhqENbBFU',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuDEVE1sbUqvvJBpCGxmNLF0uIPINJpjnTpwABw_6U1d8mYjzaKu5ej0e3iWAhMuYe1WNNjuGlpKU1EYYhTEsHsFcr2BrHMXaWlTx6KtANFIUI5D2gZzKEzybCU-FMWl36ix8sdv4oFBDSb9STu4T1NRdusw8B04OtFTywOFURsHszCXOuM6B0Kpysh6MwTayjCoG7eFHFTF_ous7p7neZHqWUtgpbYzmYESfaNhnJbV8kQgsVZv0NDv',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuDRwLEImUmreDE-B8nArWWHOTnmQudRgSnLL7rOKeda4yAJwXoh-zwMhMOjt-Hc5RBi_eendnoPG5Aed4a0VgIhxGoMD_JEZQSSwBF526J2RkRfMe-eKwRKHMOBDeSrsXRl6eljTRPrKSNCN-XqbctSvnauUmie6WAmt9pj2cKpGDIuaCbOJa_ePBatxZMHmdDnby_oR0azliaVNHGsxlRMDp35YpbzftdL3qZX_9JeBATowwpcStWI',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuDSh6eeOB2qsCvsZUknO1DEj82QGLl9E1RU1SY_ZE6ScUBanOEOjsJTQ6xi6ZWzkH_5B2SmQpR5IYbHd27ET3xGYredfXoNGkmHzhZ6mWynGR0aquLJrcgWyNOSJ0VzD01GXX6CE3j5e1-NHjYlAUOX-eZUqdFC438KCqogBiKGelqwexRrf49rajWgGzIGdL6IRfJTeqDmEnGPqYsE0pGwk2knmCSqERqhNShDN4ViQH-4oTWj9S8x',
        'https://lh3.googleusercontent.com/aida-public/AB6AXuDxtb5C7kn1L_EO12W2evmVPaDnA48q4Swb7hh9PqNciGYHJpOLI0Nj80Aid2hLSfffuclXzmZi_4htELKTBb-7_PzOGnr9iUZGi03RqDU21q3KRjJfzueOWiTMfrCZBzp38bxdiP_4BrsapEpMPbGgGmYcjNWKH9RORYzl5xZ5ZRptNm9gOHckTfAJrjUH-2t4hiCuLAmqhb0NwpxnOeSCR7I-qBJ2NbsEIvh6o7ecPXu5fb3uGgxS',
    ];

    $key = $user?->ulid ?? $user?->id ?? $user?->name ?? 'user';
    $src = $user?->avatar_path
        ? asset('storage/'.$user->avatar_path)
        : $pool[crc32((string) $key) % count($pool)];
@endphp
<img
    src="{{ $src }}"
    alt="{{ $user?->name }}"
    {{ $attributes->merge(['class' => $size.' rounded-full object-cover border border-outline-variant']) }}
>
