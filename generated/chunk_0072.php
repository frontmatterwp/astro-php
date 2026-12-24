<?php
namespace AstroValidation;
function f2683($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l5 = ($__hbG0 - 240) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l5 + 232; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 224; $t4 = 17179869184; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l5 + 208; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 212; $t8 = ($l1 + $l2) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l6 = 0;
do {
while (true) {
$t9 = f2544(($l5 + 208) & 0xFFFFFFFF);
$l7 = $t9;
$t10 = ($l7 === 4294967295);
if ($t10) { break 2; }
do {
do {
$t11 = ($l7 >= 128);
if ($t11) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t12 = ($l7 >= 2048);
if ($t12) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t13 = $l5 + 180; $t14 = 0; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l5 + 176; $t16 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 168; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l6 = ($l8 + $l6) & 0xFFFFFFFF;
$t19 = $l5 + 172; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f2743(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, 0, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l5 + 224; if ($t21 + 4 > $__hbN) __oob($t21);
$l6 = unpack('V', $__hbM, $t21)[1];
$t22 = $l5 + 228; if ($t22 + 4 > $__hbN) __oob($t22);
$l7 = unpack('V', $__hbM, $t22)[1];
$t23 = $l5 + 232; if ($t23 + 4 > $__hbN) __oob($t23);
$l8 = unpack('V', $__hbM, $t23)[1];
break 2;
} while (false);
$t24 = $l5 + 168; $t25 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$l7 = ($l1 + $l2) & 0xFFFFFFFF;
$t26 = $l5 + 172; $t27 = $l7; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$l15 = ($l3) ? 4294967296 : 0;
do {
do {
$t28 = f2544(($l5 + 168) & 0xFFFFFFFF);
$t29 = ($t28 === 96);
if ($t29) { break 1; }
f2796(($l5 + 168) & 0xFFFFFFFF, $l1, $l7);
$t30 = $l5 + 180; $t31 = $l15; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l5 + 188; $t33 = 0; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$l9 = 34;
do {
do {
do {
$t34 = f2744(($l5 + 168) & 0xFFFFFFFF, 34);
$t35 = $t34;
if ($t35) { break 1; }
$l9 = 39;
$t36 = f2744(($l5 + 168) & 0xFFFFFFFF, 39);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = $l5 + 180; if ($t38 + 4 > $__hbN) __oob($t38);
f2786(($l5 + 160) & 0xFFFFFFFF, unpack('V', $__hbM, $t38)[1]);
$l6 = 4294967295;
$t39 = $l5 + 160; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l5 + 164; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = f2745(unpack('V', $__hbM, $t39)[1], unpack('V', $__hbM, $t40)[1]);
$l7 = $t41;
break 2;
} while (false);
$t42 = $l5 + 216; $t43 = 0; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l5 + 208; $t45 = 17179869184; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l5 + 192; if ($t46 + 4 > $__hbN) __oob($t46);
$l6 = unpack('V', $__hbM, $t46)[1];
do {
while (true) {
$l7 = $l6;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t47 = $l5 + 188; if ($t47 + 4 > $__hbN) __oob($t47);
$l6 = unpack('V', $__hbM, $t47)[1];
$t48 = $l5 + 176; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ($l6 >= (unpack('V', $__hbM, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l5 + 172; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = (((unpack('V', $__hbM, $t50)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t51 + 4 > $__hbN) __oob($t51);
$l8 = unpack('V', $__hbM, $t51)[1];
$t52 = ($l8 === 92);
if ($t52) { break 1; }
$t53 = ($l8 === $l9);
if ($t53) { break 1; }
do {
$t54 = f2746($l8);
$t55 = $t54;
if ($t55) { break 1; }
f2747(($l5 + 168) & 0xFFFFFFFF);
$t56 = $l5 + 192; if ($t56 + 4 > $__hbN) __oob($t56);
$l6 = unpack('V', $__hbM, $t56)[1];
$l15 = ($l8 << (32 & 63)) | $l6;
break 11;
} while (false);
$t57 = ($l8 + 4294959064) & 0xFFFFFFFF;
if ($t57 === 0) { break 2; } elseif ($t57 === 1) { break 3; } else { break 1; }
} while (false);
$t58 = f2744(($l5 + 168) & 0xFFFFFFFF, 92);
$l3 = $t58;
$t59 = $l5 + 188; if ($t59 + 4 > $__hbN) __oob($t59);
$l8 = unpack('V', $__hbM, $t59)[1];
do {
$t60 = $l3;
if ($t60) { break 1; }
$t61 = $l5 + 192; if ($t61 + 4 > $__hbN) __oob($t61);
$l10 = unpack('V', $__hbM, $t61)[1];
$l6 = $l8;
break 9;
} while (false);
do {
do {
do {
do {
do {
do {
$t62 = $l5 + 176; if ($t62 + 4 > $__hbN) __oob($t62);
$l11 = unpack('V', $__hbM, $t62)[1];
$t63 = ($l8 >= $l11);
if ($t63) { break 1; }
do {
do {
$t64 = $l5 + 172; if ($t64 + 4 > $__hbN) __oob($t64);
$l12 = unpack('V', $__hbM, $t64)[1];
$t65 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t65 + 4 > $__hbN) __oob($t65);
$l3 = unpack('V', $__hbM, $t65)[1];
$t66 = f2748($l3);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = f2749($l3);
$t69 = ($t68 === 0);
if ($t69) { break 2; }
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
break 13;
} while (false);
$t70 = ($l3 !== 48);
if ($t70) { break 1; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t71 = ($l8 >= $l11);
if ($t71) { break 2; }
$t72 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = ((((unpack('V', $__hbM, $t72)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t73) { break 2; }
} while (false);
f2750(($l5 + 152) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t74 = $l5 + 152; if ($t74 + 4 > $__hbN) __oob($t74);
$t75 = ((unpack('V', $__hbM, $t74)[1]) !== 1);
if ($t75) { break 4; }
do {
$t76 = $l5 + 156; if ($t76 + 4 > $__hbN) __oob($t76);
$l6 = unpack('V', $__hbM, $t76)[1];
$t77 = $l6;
if ($t77) { break 1; }
$l8 = 4294967295;
do {
$t78 = $l5 + 188; if ($t78 + 4 > $__hbN) __oob($t78);
$l3 = unpack('V', $__hbM, $t78)[1];
$t79 = $l5 + 176; if ($t79 + 4 > $__hbN) __oob($t79);
$t80 = ($l3 >= (unpack('V', $__hbM, $t79)[1]));
if ($t80) { break 1; }
$t81 = $l5 + 172; if ($t81 + 4 > $__hbN) __oob($t81);
$t82 = (((unpack('V', $__hbM, $t81)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t82 + 4 > $__hbN) __oob($t82);
$l8 = unpack('V', $__hbM, $t82)[1];
} while (false);
$t83 = ($l8 === 4294967295);
if ($t83) { break 1; }
$l3 = 0;
$t84 = (($l8 & 2097150) !== 56);
if ($t84) { break 4; }
} while (false);
f2750(($l5 + 88) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t85 = $l5 + 88; if ($t85 + 4 > $__hbN) __oob($t85);
$t86 = ((unpack('V', $__hbM, $t85)[1]) === 1);
if ($t86) { break 1; }
$l3 = $l6;
break 4;
} while (false);
$t87 = $l5 + 92; if ($t87 + 4 > $__hbN) __oob($t87);
$l8 = unpack('V', $__hbM, $t87)[1];
f2750(($l5 + 80) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t88 = $l5 + 80; if ($t88 + 4 > $__hbN) __oob($t88);
$t89 = ((unpack('V', $__hbM, $t88)[1]) !== 1);
if ($t89) { break 2; }
$t90 = ($l6 > 3);
if ($t90) { break 2; }
$t91 = $l5 + 84; if ($t91 + 4 > $__hbN) __oob($t91);
$l3 = ((((($l8 << (3 & 31)) & 0xFFFFFFFF) + (($l6 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t91)[1])) & 0xFFFFFFFF;
break 3;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$l3 = 0;
break 10;
} while (false);
$l3 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t92 = $l5 + 185; if ($t92 + 1 > $__hbN) __oob($t92);
$t93 = ord($__hbM[$t92]);
if ($t93) { break 2; }
break 8;
} while (false);
$l3 = 56;
do {
do {
$t94 = f2744(($l5 + 168) & 0xFFFFFFFF, 56);
$t95 = $t94;
if ($t95) { break 1; }
$l3 = 57;
$t96 = f2744(($l5 + 168) & 0xFFFFFFFF, 57);
$t97 = ($t96 === 0);
if ($t97) { break 2; }
} while (false);
$t98 = $l5 + 185; if ($t98 + 1 > $__hbN) __oob($t98);
$t99 = ((ord($__hbM[$t98])) === 0);
if ($t99) { break 8; }
$t100 = $l5 + 180; if ($t100 + 4 > $__hbN) __oob($t100);
$l6 = unpack('V', $__hbM, $t100)[1];
$t101 = $l5 + 192; if ($t101 + 4 > $__hbN) __oob($t101);
$t102 = f2751(1106797, 33, ($l6 + $l7) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t101)[1]) + $l6) & 0xFFFFFFFF);
$l7 = $t102;
break 6;
} while (false);
$t103 = $l5 + 192; if ($t103 + 4 > $__hbN) __oob($t103);
$l10 = unpack('V', $__hbM, $t103)[1];
$t104 = $l5 + 188; if ($t104 + 4 > $__hbN) __oob($t104);
$l13 = unpack('V', $__hbM, $t104)[1];
do {
do {
do {
$t105 = f2744(($l5 + 168) & 0xFFFFFFFF, 120);
$t106 = $t105;
if ($t106) { break 1; }
$t107 = $l5 + 192; if ($t107 + 4 > $__hbN) __oob($t107);
$l10 = unpack('V', $__hbM, $t107)[1];
$t108 = $l5 + 188; if ($t108 + 4 > $__hbN) __oob($t108);
$l13 = unpack('V', $__hbM, $t108)[1];
break 2;
} while (false);
f2752(($l5 + 144) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t109 = $l5 + 144; if ($t109 + 4 > $__hbN) __oob($t109);
$t110 = ((unpack('V', $__hbM, $t109)[1]) !== 1);
if ($t110) { break 1; }
$t111 = $l5 + 148; if ($t111 + 4 > $__hbN) __oob($t111);
$l8 = unpack('V', $__hbM, $t111)[1];
f2752(($l5 + 136) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t112 = $l5 + 136; if ($t112 + 4 > $__hbN) __oob($t112);
$t113 = (unpack('V', $__hbM, $t112)[1]) & 1;
if ($t113) { break 3; }
} while (false);
$t114 = $l5 + 192; $t115 = $l10; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l5 + 188; $t117 = $l13; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
} while (false);
$t118 = f2744(($l5 + 168) & 0xFFFFFFFF, 117);
$t119 = ($t118 === 0);
if ($t119) { break 5; }
$l3 = 0;
$l8 = 4;
while (true) {
$t120 = ($l8 === 0);
if ($t120) { break 8; }
$l11 = 4294967295;
do {
$t121 = $l5 + 188; if ($t121 + 4 > $__hbN) __oob($t121);
$l12 = unpack('V', $__hbM, $t121)[1];
$t122 = $l5 + 176; if ($t122 + 4 > $__hbN) __oob($t122);
$t123 = ($l12 >= (unpack('V', $__hbM, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l5 + 172; if ($t124 + 4 > $__hbN) __oob($t124);
$t125 = (((unpack('V', $__hbM, $t124)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t125 + 4 > $__hbN) __oob($t125);
$l11 = unpack('V', $__hbM, $t125)[1];
} while (false);
do {
$t126 = f2613($l11);
$l11 = $t126;
$t127 = ($l11 === 4294967295);
if ($t127) { break 1; }
f2616(($l5 + 128) & 0xFFFFFFFF, $l11);
$t128 = $l5 + 128; if ($t128 + 4 > $__hbN) __oob($t128);
$t129 = ((unpack('V', $__hbM, $t128)[1]) !== 1);
if ($t129) { break 1; }
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t130 = $l5 + 132; if ($t130 + 4 > $__hbN) __oob($t130);
$l3 = ((unpack('V', $__hbM, $t130)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
f2747(($l5 + 168) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t131 = $l5 + 192; $t132 = $l10; if ($t131 + 4 > $__hbN) __oob($t131);
$__hbM[$t131] = chr($t132 & 255); $__hbM[$t131 + 1] = chr(($t132 >> 8) & 255); $__hbM[$t131 + 2] = chr(($t132 >> 16) & 255); $__hbM[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l5 + 188; $t134 = $l13; if ($t133 + 4 > $__hbN) __oob($t133);
$__hbM[$t133] = chr($t134 & 255); $__hbM[$t133 + 1] = chr(($t134 >> 8) & 255); $__hbM[$t133 + 2] = chr(($t134 >> 16) & 255); $__hbM[$t133 + 3] = chr(($t134 >> 24) & 255);
break 5;
} while (false);
$t135 = $l5 + 140; if ($t135 + 4 > $__hbN) __oob($t135);
$l3 = ((unpack('V', $__hbM, $t135)[1]) + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = 2;
break 8;
} while (false);
$t136 = $l5 + 180; if ($t136 + 4 > $__hbN) __oob($t136);
$l6 = unpack('V', $__hbM, $t136)[1];
$t137 = $l5 + 192; if ($t137 + 4 > $__hbN) __oob($t137);
$t138 = f2751(1106776, 21, ($l6 + $l7) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t137)[1]) + $l6) & 0xFFFFFFFF);
$l7 = $t138;
break 4;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$t139 = $l5 + 192; if ($t139 + 4 > $__hbN) __oob($t139);
$l6 = unpack('V', $__hbM, $t139)[1];
$l15 = $l6 | 35356170780672;
break 8;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$t140 = $l5 + 192; if ($t140 + 4 > $__hbN) __oob($t140);
$l6 = unpack('V', $__hbM, $t140)[1];
$l15 = $l6 | 35360465747968;
break 7;
} while (false);
do {
do {
$t141 = f2744(($l5 + 168) & 0xFFFFFFFF, 117);
$t142 = ($t141 === 0);
if ($t142) { break 1; }
$t143 = f2744(($l5 + 168) & 0xFFFFFFFF, 123);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$l3 = 0;
$t145 = $l5 + 192; if ($t145 + 4 > $__hbN) __oob($t145);
$l12 = unpack('V', $__hbM, $t145)[1];
$t146 = $l5 + 188; if ($t146 + 4 > $__hbN) __oob($t146);
$l10 = unpack('V', $__hbM, $t146)[1];
$l8 = $l10;
while (true) {
$l11 = 4294967295;
do {
$t147 = $l5 + 176; if ($t147 + 4 > $__hbN) __oob($t147);
$t148 = ($l8 >= (unpack('V', $__hbM, $t147)[1]));
if ($t148) { break 1; }
$t149 = $l5 + 172; if ($t149 + 4 > $__hbN) __oob($t149);
$t150 = (((unpack('V', $__hbM, $t149)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t150 + 4 > $__hbN) __oob($t150);
$l11 = unpack('V', $__hbM, $t150)[1];
} while (false);
do {
$t151 = f2613($l11);
$l11 = $t151;
$t152 = ($l11 === 4294967295);
if ($t152) { break 1; }
f2616(($l5 + 120) & 0xFFFFFFFF, $l11);
$t153 = $l5 + 120; if ($t153 + 4 > $__hbN) __oob($t153);
$t154 = ((unpack('V', $__hbM, $t153)[1]) !== 1);
if ($t154) { break 1; }
$t155 = ($l3 > 268435455);
if ($t155) { break 4; }
$t156 = $l5 + 124; if ($t156 + 4 > $__hbN) __oob($t156);
$l8 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l3 = ((unpack('V', $__hbM, $t156)[1]) + $l8) & 0xFFFFFFFF;
$t157 = ($l3 < $l8);
if ($t157) { break 4; }
f2747(($l5 + 168) & 0xFFFFFFFF);
$t158 = $l5 + 188; if ($t158 + 4 > $__hbN) __oob($t158);
$l8 = unpack('V', $__hbM, $t158)[1];
continue 2;
} while (false);
break;
}
$t159 = $l5 + 192; if ($t159 + 4 > $__hbN) __oob($t159);
$t160 = ((((int)(($l8 !== $l10))) | ((int)(((unpack('V', $__hbM, $t159)[1]) !== $l12)))) !== 1);
if ($t160) { break 1; }
$t161 = ($l3 >= 1114112);
if ($t161) { break 1; }
$t162 = f2744(($l5 + 168) & 0xFFFFFFFF, 125);
$t163 = $t162;
if ($t163) { break 4; }
} while (false);
$t164 = $l5 + 192; $t165 = $l7; if ($t164 + 4 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255); $__hbM[$t164 + 1] = chr(($t165 >> 8) & 255); $__hbM[$t164 + 2] = chr(($t165 >> 16) & 255); $__hbM[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l5 + 188; $t167 = $l6; if ($t166 + 4 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255); $__hbM[$t166 + 1] = chr(($t167 >> 8) & 255); $__hbM[$t166 + 2] = chr(($t167 >> 16) & 255); $__hbM[$t166 + 3] = chr(($t167 >> 24) & 255);
$l10 = $l7;
break 6;
} while (false);
$t168 = $l5 + 192; if ($t168 + 4 > $__hbN) __oob($t168);
$l8 = unpack('V', $__hbM, $t168)[1];
$t169 = $l5 + 180; if ($t169 + 4 > $__hbN) __oob($t169);
$l6 = unpack('V', $__hbM, $t169)[1];
f2667(($l5 + 224) & 0xFFFFFFFF, 1118029, 33);
$t170 = f2632(($l5 + 224) & 0xFFFFFFFF);
$t171 = f2628($t170, ($l6 + $l7) & 0xFFFFFFFF, ($l8 + $l6) & 0xFFFFFFFF);
$l7 = $t171;
} while (false);
f2662(($l5 + 208) & 0xFFFFFFFF);
$l6 = 4294967295;
break 9;
} while (false);
$l8 = 1;
break 2;
} while (false);
$l8 = 0;
} while (false);
$t172 = $l5 + 192; if ($t172 + 4 > $__hbN) __oob($t172);
$l6 = unpack('V', $__hbM, $t172)[1];
$l15 = ($l3 << (32 & 63)) | $l6;
break 3;
} while (false);
$t173 = f2744(($l5 + 168) & 0xFFFFFFFF, 92);
$t174 = ($t173 === 0);
if ($t174) { break 4; }
$t175 = $l5 + 188; if ($t175 + 4 > $__hbN) __oob($t175);
$l8 = unpack('V', $__hbM, $t175)[1];
$t176 = $l5 + 176; if ($t176 + 4 > $__hbN) __oob($t176);
$l3 = unpack('V', $__hbM, $t176)[1];
$t177 = ($l8 >= $l3);
if ($t177) { break 4; }
$l15 = 42949672960;
do {
do {
do {
do {
do {
do {
$t178 = $l5 + 172; if ($t178 + 4 > $__hbN) __oob($t178);
$l12 = unpack('V', $__hbM, $t178)[1];
$t179 = (($l12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t179 + 4 > $__hbN) __oob($t179);
$l11 = unpack('V', $__hbM, $t179)[1];
$t180 = ($l11 + 4294967286) & 0xFFFFFFFF;
if ($t180 === 0) { break 5; } elseif ($t180 === 1) { break 10; } elseif ($t180 === 2) { break 10; } elseif ($t180 === 3) { break 2; } else { break 1; }
} while (false);
$t181 = ($l11 + 4294959064) & 0xFFFFFFFF;
if ($t181 === 0) { break 3; } elseif ($t181 === 1) { break 2; } else { break 9; }
} while (false);
$l15 = 55834574848;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t182 = ($l6 >= $l3);
if ($t182) { break 3; }
$t183 = (($l12 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t183 + 4 > $__hbN) __oob($t183);
$l6 = unpack('V', $__hbM, $t183)[1];
f2747(($l5 + 168) & 0xFFFFFFFF);
$l16 = 55834574848;
$l15 = 42949672960;
$t184 = ($l6 === 10);
if ($t184) { break 3; }
break 4;
} while (false);
$l15 = 35360465747968;
break 2;
} while (false);
$l15 = 35356170780672;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$l16 = $l15;
} while (false);
$t185 = $l5 + 192; if ($t185 + 4 > $__hbN) __oob($t185);
$l6 = unpack('V', $__hbM, $t185)[1];
$l15 = $l16 | $l6;
} while (false);
$l8 = 0;
} while (false);
$t186 = $l5 + 236; $t187 = $l8; if ($t186 + 1 > $__hbN) __oob($t186);
$__hbM[$t186] = chr($t187 & 255);
$t188 = $l5 + 228; $t189 = $l15; if ($t188 + 8 > $__hbN) __oob($t188);
__st64($__hbM, $t188, $t189);
$t190 = $l5 + 224; $t191 = $l7; if ($t190 + 4 > $__hbN) __oob($t190);
$__hbM[$t190] = chr($t191 & 255); $__hbM[$t190 + 1] = chr(($t191 >> 8) & 255); $__hbM[$t190 + 2] = chr(($t191 >> 16) & 255); $__hbM[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l5 + 180; if ($t192 + 4 > $__hbN) __oob($t192);
$t193 = $l5 + 184; if ($t193 + 1 > $__hbN) __oob($t193);
f2743(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, unpack('V', $__hbM, $t192)[1], ord($__hbM[$t193]));
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l5 + 192; $t195 = $l10; if ($t194 + 4 > $__hbN) __oob($t194);
$__hbM[$t194] = chr($t195 & 255); $__hbM[$t194 + 1] = chr(($t195 >> 8) & 255); $__hbM[$t194 + 2] = chr(($t195 >> 16) & 255); $__hbM[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l5 + 188; $t197 = $l6; if ($t196 + 4 > $__hbN) __oob($t196);
$__hbM[$t196] = chr($t197 & 255); $__hbM[$t196 + 1] = chr(($t197 >> 8) & 255); $__hbM[$t196 + 2] = chr(($t197 >> 16) & 255); $__hbM[$t196 + 3] = chr(($t197 >> 24) & 255);
$l6 = 4294967295;
$t198 = $l5 + 212; if ($t198 + 4 > $__hbN) __oob($t198);
$l7 = unpack('V', $__hbM, $t198)[1];
$t199 = $l5 + 208; if ($t199 + 4 > $__hbN) __oob($t199);
$l8 = unpack('V', $__hbM, $t199)[1];
$t200 = ($l8 === 4294967295);
if ($t200) { break 1; }
$t201 = $l5 + 216; if ($t201 + 4 > $__hbN) __oob($t201);
$t202 = $l5 + 204; $t203 = unpack('V', $__hbM, $t201)[1]; if ($t202 + 4 > $__hbN) __oob($t202);
$__hbM[$t202] = chr($t203 & 255); $__hbM[$t202 + 1] = chr(($t203 >> 8) & 255); $__hbM[$t202 + 2] = chr(($t203 >> 16) & 255); $__hbM[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l5 + 200; $t205 = $l7; if ($t204 + 4 > $__hbN) __oob($t204);
$__hbM[$t204] = chr($t205 & 255); $__hbM[$t204 + 1] = chr(($t205 >> 8) & 255); $__hbM[$t204 + 2] = chr(($t205 >> 16) & 255); $__hbM[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l5 + 196; $t207 = $l8; if ($t206 + 4 > $__hbN) __oob($t206);
$__hbM[$t206] = chr($t207 & 255); $__hbM[$t206 + 1] = chr(($t207 >> 8) & 255); $__hbM[$t206 + 2] = chr(($t207 >> 16) & 255); $__hbM[$t206 + 3] = chr(($t207 >> 24) & 255);
do {
$t208 = f2744(($l5 + 168) & 0xFFFFFFFF, $l9);
$t209 = $t208;
if ($t209) { break 1; }
$t210 = $l5 + 192; if ($t210 + 4 > $__hbN) __oob($t210);
$t211 = $l5 + 180; if ($t211 + 4 > $__hbN) __oob($t211);
f2786(($l5 + 112) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t210)[1]) + (unpack('V', $__hbM, $t211)[1])) & 0xFFFFFFFF);
$t212 = $l5 + 112; if ($t212 + 4 > $__hbN) __oob($t212);
$t213 = $l5 + 116; if ($t213 + 4 > $__hbN) __oob($t213);
$t214 = f2745(unpack('V', $__hbM, $t212)[1], unpack('V', $__hbM, $t213)[1]);
$l7 = $t214;
f2662(($l5 + 196) & 0xFFFFFFFF);
$l6 = 4294967295;
break 2;
} while (false);
$t215 = $l5 + 192; if ($t215 + 4 > $__hbN) __oob($t215);
$l7 = unpack('V', $__hbM, $t215)[1];
$t216 = $l5 + 180; if ($t216 + 4 > $__hbN) __oob($t216);
$l8 = unpack('V', $__hbM, $t216)[1];
do {
$t217 = $l5 + 188; if ($t217 + 4 > $__hbN) __oob($t217);
$t218 = $l5 + 176; if ($t218 + 4 > $__hbN) __oob($t218);
$t219 = ((unpack('V', $__hbM, $t217)[1]) < (unpack('V', $__hbM, $t218)[1]));
if ($t219) { break 1; }
f2788(($l5 + 104) & 0xFFFFFFFF, $l8, $l7);
$t220 = $l5 + 204; if ($t220 + 4 > $__hbN) __oob($t220);
$l8 = unpack('V', $__hbM, $t220)[1];
$t221 = $l5 + 200; if ($t221 + 4 > $__hbN) __oob($t221);
$l7 = unpack('V', $__hbM, $t221)[1];
$t222 = $l5 + 196; if ($t222 + 4 > $__hbN) __oob($t222);
$l6 = unpack('V', $__hbM, $t222)[1];
break 3;
} while (false);
f2786(($l5 + 96) & 0xFFFFFFFF, ($l7 + $l8) & 0xFFFFFFFF);
$t223 = $l5 + 96; if ($t223 + 4 > $__hbN) __oob($t223);
$t224 = $l5 + 100; if ($t224 + 4 > $__hbN) __oob($t224);
$t225 = f2745(unpack('V', $__hbM, $t223)[1], unpack('V', $__hbM, $t224)[1]);
$l7 = $t225;
f2662(($l5 + 196) & 0xFFFFFFFF);
} while (false);
} while (false);
f2660(($l5 + 168) & 0xFFFFFFFF);
$t226 = ($l6 !== 4294967295);
if ($t226) { break 3; }
$t227 = $l0; $t228 = 4294967295; if ($t227 + 4 > $__hbN) __oob($t227);
$__hbM[$t227] = chr($t228 & 255); $__hbM[$t227 + 1] = chr(($t228 >> 8) & 255); $__hbM[$t227 + 2] = chr(($t228 >> 16) & 255); $__hbM[$t227 + 3] = chr(($t228 >> 24) & 255);
break 2;
} while (false);
f2796(($l5 + 168) & 0xFFFFFFFF, $l1, $l7);
$t229 = $l5 + 180; $t230 = $l15; if ($t229 + 8 > $__hbN) __oob($t229);
__st64($__hbM, $t229, $t230);
$t231 = $l5 + 188; $t232 = 0; if ($t231 + 8 > $__hbN) __oob($t231);
__st64($__hbM, $t231, $t232);
do {
do {
do {
$t233 = f2744(($l5 + 168) & 0xFFFFFFFF, 96);
$t234 = $t233;
if ($t234) { break 1; }
$t235 = $l5 + 180; if ($t235 + 4 > $__hbN) __oob($t235);
f2786(($l5 + 72) & 0xFFFFFFFF, unpack('V', $__hbM, $t235)[1]);
$l6 = 4294967295;
$t236 = $l5 + 72; if ($t236 + 4 > $__hbN) __oob($t236);
$t237 = $l5 + 76; if ($t237 + 4 > $__hbN) __oob($t237);
$t238 = f2753(unpack('V', $__hbM, $t236)[1], unpack('V', $__hbM, $t237)[1]);
$l7 = $t238;
break 2;
} while (false);
$t239 = $l5 + 216; $t240 = 0; if ($t239 + 4 > $__hbN) __oob($t239);
$__hbM[$t239] = chr($t240 & 255); $__hbM[$t239 + 1] = chr(($t240 >> 8) & 255); $__hbM[$t239 + 2] = chr(($t240 >> 16) & 255); $__hbM[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l5 + 208; $t242 = 17179869184; if ($t241 + 8 > $__hbN) __oob($t241);
__st64($__hbM, $t241, $t242);
do {
while (true) {
$t243 = $l5 + 192; if ($t243 + 4 > $__hbN) __oob($t243);
$l8 = unpack('V', $__hbM, $t243)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t244 = $l5 + 188; if ($t244 + 4 > $__hbN) __oob($t244);
$l7 = unpack('V', $__hbM, $t244)[1];
$t245 = $l5 + 176; if ($t245 + 4 > $__hbN) __oob($t245);
$l6 = unpack('V', $__hbM, $t245)[1];
$t246 = ($l7 >= $l6);
if ($t246) { break 1; }
$t247 = $l5 + 172; if ($t247 + 4 > $__hbN) __oob($t247);
$l3 = unpack('V', $__hbM, $t247)[1];
$t248 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t248 + 4 > $__hbN) __oob($t248);
$t249 = ((unpack('V', $__hbM, $t248)[1]) !== 36);
if ($t249) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t250 = ($l7 >= $l6);
if ($t250) { break 2; }
$t251 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t251 + 4 > $__hbN) __oob($t251);
$t252 = ((unpack('V', $__hbM, $t251)[1]) !== 123);
if ($t252) { break 2; }
} while (false);
$t253 = f2744(($l5 + 168) & 0xFFFFFFFF, 92);
$l7 = $t253;
$t254 = $l5 + 188; if ($t254 + 4 > $__hbN) __oob($t254);
$l6 = unpack('V', $__hbM, $t254)[1];
$t255 = ($l7 === 0);
if ($t255) { break 8; }
do {
$t256 = $l5 + 176; if ($t256 + 4 > $__hbN) __oob($t256);
$l3 = unpack('V', $__hbM, $t256)[1];
$t257 = ($l6 >= $l3);
if ($t257) { break 1; }
do {
do {
$t258 = $l5 + 172; if ($t258 + 4 > $__hbN) __oob($t258);
$l11 = unpack('V', $__hbM, $t258)[1];
$t259 = (($l11 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t259 + 4 > $__hbN) __oob($t259);
$l7 = unpack('V', $__hbM, $t259)[1];
$t260 = f2748($l7);
$t261 = $t260;
if ($t261) { break 1; }
$t262 = f2749($l7);
$t263 = ($t262 === 0);
if ($t263) { break 2; }
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$l3 = 0;
break 7;
} while (false);
$t264 = ($l7 !== 48);
if ($t264) { break 1; }
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t265 = ($l7 >= $l3);
if ($t265) { break 3; }
$t266 = (($l11 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t266 + 4 > $__hbN) __oob($t266);
$t267 = ((((unpack('V', $__hbM, $t266)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t267) { break 3; }
} while (false);
do {
$t268 = f2744(($l5 + 168) & 0xFFFFFFFF, 120);
$t269 = ($t268 === 0);
if ($t269) { break 1; }
f2752(($l5 + 16) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t270 = $l5 + 16; if ($t270 + 4 > $__hbN) __oob($t270);
$l7 = unpack('V', $__hbM, $t270)[1];
$t271 = $l5 + 20; if ($t271 + 4 > $__hbN) __oob($t271);
$l6 = unpack('V', $__hbM, $t271)[1];
f2752(($l5 + 8) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
do {
$t272 = ($l7 !== 1);
if ($t272) { break 1; }
$t273 = $l5 + 8; if ($t273 + 4 > $__hbN) __oob($t273);
$t274 = (unpack('V', $__hbM, $t273)[1]) & 1;
if ($t274) { break 2; }
} while (false);
$t275 = $l5 + 192; if ($t275 + 4 > $__hbN) __oob($t275);
$l7 = unpack('V', $__hbM, $t275)[1];
$t276 = $l5 + 180; if ($t276 + 4 > $__hbN) __oob($t276);
$l6 = unpack('V', $__hbM, $t276)[1];
f2667(($l5 + 224) & 0xFFFFFFFF, 1118123, 27);
$t277 = f2632(($l5 + 224) & 0xFFFFFFFF);
$l7 = ($l7 + $l6) & 0xFFFFFFFF;
$t278 = f2628($t277, $l7, $l7);
$l7 = $t278;
break 11;
} while (false);
$t279 = $l5 + 12; if ($t279 + 4 > $__hbN) __oob($t279);
$l7 = ((($l6 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__hbM, $t279)[1])) & 0xFFFFFFFF;
$l3 = 2;
break 6;
} while (false);
$t280 = $l5 + 192; if ($t280 + 4 > $__hbN) __oob($t280);
$l9 = unpack('V', $__hbM, $t280)[1];
$t281 = $l5 + 188; if ($t281 + 4 > $__hbN) __oob($t281);
$l6 = unpack('V', $__hbM, $t281)[1];
$t282 = f2744(($l5 + 168) & 0xFFFFFFFF, 117);
$t283 = ($t282 === 0);
if ($t283) { break 3; }
$l7 = 0;
$l3 = 4;
$t284 = $l5 + 192; if ($t284 + 4 > $__hbN) __oob($t284);
$l14 = unpack('V', $__hbM, $t284)[1];
$t285 = $l5 + 188; if ($t285 + 4 > $__hbN) __oob($t285);
$l13 = unpack('V', $__hbM, $t285)[1];
while (true) {
$t286 = ($l3 === 0);
if ($t286) { break 5; }
$l11 = 4294967295;
do {
$t287 = $l5 + 188; if ($t287 + 4 > $__hbN) __oob($t287);
$l12 = unpack('V', $__hbM, $t287)[1];
$t288 = $l5 + 176; if ($t288 + 4 > $__hbN) __oob($t288);
$l10 = unpack('V', $__hbM, $t288)[1];
$t289 = ($l12 >= $l10);
if ($t289) { break 1; }
$t290 = $l5 + 172; if ($t290 + 4 > $__hbN) __oob($t290);
$t291 = (((unpack('V', $__hbM, $t290)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t291 + 4 > $__hbN) __oob($t291);
$l11 = unpack('V', $__hbM, $t291)[1];
} while (false);
do {
$t292 = f2613($l11);
$l11 = $t292;
$t293 = ($l11 === 4294967295);
if ($t293) { break 1; }
f2616(($l5 + 64) & 0xFFFFFFFF, $l11);
$t294 = $l5 + 64; if ($t294 + 4 > $__hbN) __oob($t294);
$t295 = ((unpack('V', $__hbM, $t294)[1]) !== 1);
if ($t295) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t296 = $l5 + 68; if ($t296 + 4 > $__hbN) __oob($t296);
$l7 = ((unpack('V', $__hbM, $t296)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
f2747(($l5 + 168) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t297 = $l5 + 192; $t298 = $l14; if ($t297 + 4 > $__hbN) __oob($t297);
$__hbM[$t297] = chr($t298 & 255); $__hbM[$t297 + 1] = chr(($t298 >> 8) & 255); $__hbM[$t297 + 2] = chr(($t298 >> 16) & 255); $__hbM[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l5 + 188; $t300 = $l13; if ($t299 + 4 > $__hbN) __oob($t299);
$__hbM[$t299] = chr($t300 & 255); $__hbM[$t299 + 1] = chr(($t300 >> 8) & 255); $__hbM[$t299 + 2] = chr(($t300 >> 16) & 255); $__hbM[$t299 + 3] = chr(($t300 >> 24) & 255);
do {
$t301 = ($l13 >= $l10);
if ($t301) { break 1; }
$t302 = $l5 + 172; if ($t302 + 4 > $__hbN) __oob($t302);
$t303 = (((unpack('V', $__hbM, $t302)[1]) + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t303 + 4 > $__hbN) __oob($t303);
$t304 = ((unpack('V', $__hbM, $t303)[1]) !== 123);
if ($t304) { break 1; }
$t305 = $l5 + 192; $t306 = $l9; if ($t305 + 4 > $__hbN) __oob($t305);
$__hbM[$t305] = chr($t306 & 255); $__hbM[$t305 + 1] = chr(($t306 >> 8) & 255); $__hbM[$t305 + 2] = chr(($t306 >> 16) & 255); $__hbM[$t305 + 3] = chr(($t306 >> 24) & 255);
$t307 = $l5 + 188; $t308 = $l6; if ($t307 + 4 > $__hbN) __oob($t307);
$__hbM[$t307] = chr($t308 & 255); $__hbM[$t307 + 1] = chr(($t308 >> 8) & 255); $__hbM[$t307 + 2] = chr(($t308 >> 16) & 255); $__hbM[$t307 + 3] = chr(($t308 >> 24) & 255);
break 4;
} while (false);
$t309 = $l5 + 180; if ($t309 + 4 > $__hbN) __oob($t309);
$l7 = unpack('V', $__hbM, $t309)[1];
$t310 = f2754(($l7 + $l8) & 0xFFFFFFFF, ($l7 + $l14) & 0xFFFFFFFF);
$l7 = $t310;
break 9;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$t311 = $l5 + 192; if ($t311 + 4 > $__hbN) __oob($t311);
$l15 = (unpack('V', $__hbM, $t311)[1]) | 154618822656;
break 9;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
$l7 = 0;
$l3 = 0;
break 3;
} while (false);
do {
$t312 = f2744(($l5 + 168) & 0xFFFFFFFF, 117);
$t313 = $t312;
if ($t313) { break 1; }
$t314 = $l5 + 192; if ($t314 + 4 > $__hbN) __oob($t314);
$l9 = unpack('V', $__hbM, $t314)[1];
$t315 = $l5 + 188; if ($t315 + 4 > $__hbN) __oob($t315);
$l6 = unpack('V', $__hbM, $t315)[1];
break 4;
} while (false);
do {
$t316 = f2744(($l5 + 168) & 0xFFFFFFFF, 123);
$t317 = $t316;
if ($t317) { break 1; }
$t318 = $l5 + 192; $t319 = $l9; if ($t318 + 4 > $__hbN) __oob($t318);
$__hbM[$t318] = chr($t319 & 255); $__hbM[$t318 + 1] = chr(($t319 >> 8) & 255); $__hbM[$t318 + 2] = chr(($t319 >> 16) & 255); $__hbM[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l5 + 188; $t321 = $l6; if ($t320 + 4 > $__hbN) __oob($t320);
$__hbM[$t320] = chr($t321 & 255); $__hbM[$t320 + 1] = chr(($t321 >> 8) & 255); $__hbM[$t320 + 2] = chr(($t321 >> 16) & 255); $__hbM[$t320 + 3] = chr(($t321 >> 24) & 255);
break 4;
} while (false);
f2755(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, $l8);
$t322 = $l5 + 224; if ($t322 + 4 > $__hbN) __oob($t322);
$l7 = unpack('V', $__hbM, $t322)[1];
$t323 = ($l7 === 2);
if ($t323) { break 4; }
do {
do {
$t324 = ($l7 !== 1);
if ($t324) { break 1; }
$t325 = $l5 + 228; if ($t325 + 4 > $__hbN) __oob($t325);
$l7 = unpack('V', $__hbM, $t325)[1];
$t326 = ($l7 < 1114112);
if ($t326) { break 2; }
} while (false);
$t327 = $l5 + 180; if ($t327 + 4 > $__hbN) __oob($t327);
$l7 = unpack('V', $__hbM, $t327)[1];
$t328 = $l5 + 192; if ($t328 + 4 > $__hbN) __oob($t328);
$t329 = f2754(($l7 + $l8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t328)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t329;
break 7;
} while (false);
$t330 = f2744(($l5 + 168) & 0xFFFFFFFF, 125);
$t331 = $t330;
if ($t331) { break 1; }
$t332 = $l5 + 180; if ($t332 + 4 > $__hbN) __oob($t332);
$l7 = unpack('V', $__hbM, $t332)[1];
$t333 = $l5 + 192; if ($t333 + 4 > $__hbN) __oob($t333);
$t334 = f2754(($l7 + $l8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t333)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t334;
break 6;
} while (false);
$l3 = 1;
} while (false);
$t335 = $l5 + 192; if ($t335 + 4 > $__hbN) __oob($t335);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__hbM, $t335)[1]);
break 6;
} while (false);
$t336 = f2744(($l5 + 168) & 0xFFFFFFFF, 48);
$l3 = $t336;
$t337 = $l5 + 188; if ($t337 + 4 > $__hbN) __oob($t337);
$l7 = unpack('V', $__hbM, $t337)[1];
do {
do {
do {
do {
$t338 = $l3;
if ($t338) { break 1; }
$t339 = $l5 + 176; if ($t339 + 4 > $__hbN) __oob($t339);
$l3 = unpack('V', $__hbM, $t339)[1];
break 2;
} while (false);
do {
do {
$t340 = $l5 + 176; if ($t340 + 4 > $__hbN) __oob($t340);
$l3 = unpack('V', $__hbM, $t340)[1];
$t341 = ($l7 >= $l3);
if ($t341) { break 1; }
$t342 = $l5 + 172; if ($t342 + 4 > $__hbN) __oob($t342);
$t343 = (((unpack('V', $__hbM, $t342)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t343 + 4 > $__hbN) __oob($t343);
$l7 = unpack('V', $__hbM, $t343)[1];
$t344 = ((($l7 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t344) { break 2; }
} while (false);
$t345 = $l5 + 192; $t346 = $l9; if ($t345 + 4 > $__hbN) __oob($t345);
$__hbM[$t345] = chr($t346 & 255); $__hbM[$t345 + 1] = chr(($t346 >> 8) & 255); $__hbM[$t345 + 2] = chr(($t346 >> 16) & 255); $__hbM[$t345 + 3] = chr(($t346 >> 24) & 255);
$t347 = $l5 + 188; $t348 = $l6; if ($t347 + 4 > $__hbN) __oob($t347);
$__hbM[$t347] = chr($t348 & 255); $__hbM[$t347 + 1] = chr(($t348 >> 8) & 255); $__hbM[$t347 + 2] = chr(($t348 >> 16) & 255); $__hbM[$t347 + 3] = chr(($t348 >> 24) & 255);
$l7 = $l6;
break 2;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$t349 = ($l7 >= $l3);
if ($t349) { break 1; }
$t350 = $l5 + 172; if ($t350 + 4 > $__hbN) __oob($t350);
$t351 = (((unpack('V', $__hbM, $t350)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t351 + 4 > $__hbN) __oob($t351);
$l7 = unpack('V', $__hbM, $t351)[1];
$t352 = ((($l7 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t352) { break 2; }
} while (false);
$t353 = f2744(($l5 + 168) & 0xFFFFFFFF, 120);
$t354 = $t353;
if ($t354) { break 2; }
$t355 = f2744(($l5 + 168) & 0xFFFFFFFF, 117);
$t356 = $t355;
if ($t356) { break 3; }
$t357 = $l5 + 188; if ($t357 + 4 > $__hbN) __oob($t357);
$l6 = unpack('V', $__hbM, $t357)[1];
break 7;
} while (false);
f2747(($l5 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
$t358 = $l5 + 192; if ($t358 + 4 > $__hbN) __oob($t358);
f2755(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, unpack('V', $__hbM, $t358)[1]);
$l7 = 120;
$t359 = $l5 + 224; if ($t359 + 4 > $__hbN) __oob($t359);
$t360 = unpack('V', $__hbM, $t359)[1];
if ($t360 === 0) { break 2; } elseif ($t360 === 1) { break 3; } elseif ($t360 === 2) { break 4; } else { break 3; }
} while (false);
$t361 = $l5 + 192; if ($t361 + 4 > $__hbN) __oob($t361);
$l7 = unpack('V', $__hbM, $t361)[1];
do {
$t362 = f2744(($l5 + 168) & 0xFFFFFFFF, 123);
$t363 = $t362;
if ($t363) { break 1; }
$l3 = 4;
do {
while (true) {
$t364 = ($l3 === 0);
if ($t364) { break 2; }
$l7 = 117;
$t365 = $l5 + 188; if ($t365 + 4 > $__hbN) __oob($t365);
$l11 = unpack('V', $__hbM, $t365)[1];
$t366 = $l5 + 176; if ($t366 + 4 > $__hbN) __oob($t366);
$t367 = ($l11 >= (unpack('V', $__hbM, $t366)[1]));
if ($t367) { break 4; }
$t368 = $l5 + 172; if ($t368 + 4 > $__hbN) __oob($t368);
$t369 = (((unpack('V', $__hbM, $t368)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t369 + 4 > $__hbN) __oob($t369);
$t370 = $l5 + 220; $t371 = unpack('V', $__hbM, $t369)[1]; if ($t370 + 4 > $__hbN) __oob($t370);
$__hbM[$t370] = chr($t371 & 255); $__hbM[$t370 + 1] = chr(($t371 >> 8) & 255); $__hbM[$t370 + 2] = chr(($t371 >> 16) & 255); $__hbM[$t370 + 3] = chr(($t371 >> 24) & 255);
$t372 = f2614(($l5 + 220) & 0xFFFFFFFF);
$t373 = ($t372 === 0);
if ($t373) { break 4; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
f2747(($l5 + 168) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t374 = $l5 + 188; if ($t374 + 4 > $__hbN) __oob($t374);
$l7 = unpack('V', $__hbM, $t374)[1];
$t375 = $l5 + 176; if ($t375 + 4 > $__hbN) __oob($t375);
$t376 = ($l7 >= (unpack('V', $__hbM, $t375)[1]));
if ($t376) { break 3; }
$t377 = $l5 + 172; if ($t377 + 4 > $__hbN) __oob($t377);
$t378 = (((unpack('V', $__hbM, $t377)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t378 + 4 > $__hbN) __oob($t378);
$t379 = $l5 + 220; $t380 = unpack('V', $__hbM, $t378)[1]; if ($t379 + 4 > $__hbN) __oob($t379);
$__hbM[$t379] = chr($t380 & 255); $__hbM[$t379 + 1] = chr(($t380 >> 8) & 255); $__hbM[$t379 + 2] = chr(($t380 >> 16) & 255); $__hbM[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = f2614(($l5 + 220) & 0xFFFFFFFF);
break 3;
} while (false);
f2755(($l5 + 224) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, $l7);
$l7 = 117;
do {
$t382 = $l5 + 224; if ($t382 + 4 > $__hbN) __oob($t382);
$t383 = unpack('V', $__hbM, $t382)[1];
if ($t383 === 0) { break 2; } elseif ($t383 === 1) { break 1; } elseif ($t383 === 2) { break 4; } else { break 1; }
} while (false);
$t384 = f2744(($l5 + 168) & 0xFFFFFFFF, 125);
$t385 = $t384;
if ($t385) { break 2; }
} while (false);
$t386 = $l5 + 192; if ($t386 + 4 > $__hbN) __oob($t386);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__hbM, $t386)[1]);
break 5;
} while (false);
$t387 = $l5 + 192; $t388 = $l9; if ($t387 + 4 > $__hbN) __oob($t387);
$__hbM[$t387] = chr($t388 & 255); $__hbM[$t387 + 1] = chr(($t388 >> 8) & 255); $__hbM[$t387 + 2] = chr(($t388 >> 16) & 255); $__hbM[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l5 + 188; $t390 = $l6; if ($t389 + 4 > $__hbN) __oob($t389);
$__hbM[$t389] = chr($t390 & 255); $__hbM[$t389 + 1] = chr(($t390 >> 8) & 255); $__hbM[$t389 + 2] = chr(($t390 >> 16) & 255); $__hbM[$t389 + 3] = chr(($t390 >> 24) & 255);
break 2;
} while (false);
$t391 = $l5 + 228; if ($t391 + 4 > $__hbN) __oob($t391);
$l7 = unpack('V', $__hbM, $t391)[1];
break 2;
} while (false);
$t392 = $l5 + 192; if ($t392 + 4 > $__hbN) __oob($t392);
$l7 = unpack('V', $__hbM, $t392)[1];
do {
$t393 = f2744(($l5 + 168) & 0xFFFFFFFF, 92);
$t394 = ($t393 === 0);
if ($t394) { break 1; }
f2756(($l5 + 56) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
$t395 = $l5 + 56; if ($t395 + 4 > $__hbN) __oob($t395);
$t396 = (((unpack('V', $__hbM, $t395)[1]) & 1) === 0);
if ($t396) { break 1; }
$t397 = $l5 + 60; if ($t397 + 4 > $__hbN) __oob($t397);
$t398 = $l5 + 192; if ($t398 + 4 > $__hbN) __oob($t398);
$l15 = (((unpack('V', $__hbM, $t397)[1])) << (32 & 63)) | (unpack('V', $__hbM, $t398)[1]);
break 3;
} while (false);
$t399 = $l5 + 192; $t400 = $l7; if ($t399 + 4 > $__hbN) __oob($t399);
$__hbM[$t399] = chr($t400 & 255); $__hbM[$t399 + 1] = chr(($t400 >> 8) & 255); $__hbM[$t399 + 2] = chr(($t400 >> 16) & 255); $__hbM[$t399 + 3] = chr(($t400 >> 24) & 255);
$t401 = $l5 + 188; $t402 = $l6; if ($t401 + 4 > $__hbN) __oob($t401);
$__hbM[$t401] = chr($t402 & 255); $__hbM[$t401 + 1] = chr(($t402 >> 8) & 255); $__hbM[$t401 + 2] = chr(($t402 >> 16) & 255); $__hbM[$t401 + 3] = chr(($t402 >> 24) & 255);
f2756(($l5 + 48) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
do {
$t403 = $l5 + 48; if ($t403 + 4 > $__hbN) __oob($t403);
$t404 = ((unpack('V', $__hbM, $t403)[1]) !== 1);
if ($t404) { break 1; }
$t405 = $l5 + 52; if ($t405 + 4 > $__hbN) __oob($t405);
$t406 = $l5 + 192; if ($t406 + 4 > $__hbN) __oob($t406);
$l15 = (((unpack('V', $__hbM, $t405)[1])) << (32 & 63)) | (unpack('V', $__hbM, $t406)[1]);
break 3;
} while (false);
$t407 = $l5 + 188; if ($t407 + 4 > $__hbN) __oob($t407);
$l7 = unpack('V', $__hbM, $t407)[1];
$t408 = $l5 + 176; if ($t408 + 4 > $__hbN) __oob($t408);
$t409 = ($l7 >= (unpack('V', $__hbM, $t408)[1]));
if ($t409) { break 5; }
do {
do {
$t410 = $l5 + 172; if ($t410 + 4 > $__hbN) __oob($t410);
$t411 = (((unpack('V', $__hbM, $t410)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t411 + 4 > $__hbN) __oob($t411);
$l7 = unpack('V', $__hbM, $t411)[1];
$t412 = ($l7 + 4294967204) & 0xFFFFFFFF;
if ($t412 === 0) { break 7; } elseif ($t412 === 1) { break 2; } elseif ($t412 === 2) { break 2; } elseif ($t412 === 3) { break 2; } elseif ($t412 === 4) { break 7; } else { break 1; }
} while (false);
$t413 = ($l7 !== 36);
if ($t413) { break 1; }
$t414 = $l5 + 192; if ($t414 + 4 > $__hbN) __oob($t414);
$l6 = unpack('V', $__hbM, $t414)[1];
$t415 = $l5 + 180; if ($t415 + 4 > $__hbN) __oob($t415);
$l7 = unpack('V', $__hbM, $t415)[1];
f2667(($l5 + 224) & 0xFFFFFFFF, 1118150, 51);
$t416 = f2632(($l5 + 224) & 0xFFFFFFFF);
$t417 = f2628($t416, ($l7 + $l8) & 0xFFFFFFFF, ($l6 + $l7) & 0xFFFFFFFF);
$l7 = $t417;
break 2;
} while (false);
$t418 = f2746($l7);
$t419 = $t418;
if ($t419) { break 5; }
f2747(($l5 + 168) & 0xFFFFFFFF);
$t420 = $l5 + 192; if ($t420 + 4 > $__hbN) __oob($t420);
$l15 = ($l7 << (32 & 63)) | (unpack('V', $__hbM, $t420)[1]);
break 2;
} while (false);
f2662(($l5 + 208) & 0xFFFFFFFF);
$l6 = 4294967295;
break 5;
} while (false);
$l3 = 0;
} while (false);
$t421 = $l5 + 184; if ($t421 + 1 > $__hbN) __oob($t421);
$l11 = ord($__hbM[$t421]);
$t422 = $l5 + 180; if ($t422 + 4 > $__hbN) __oob($t422);
$l7 = unpack('V', $__hbM, $t422)[1];
$l6 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$t423 = $l5 + 220; $t424 = $l6; if ($t423 + 4 > $__hbN) __oob($t423);
$__hbM[$t423] = chr($t424 & 255); $__hbM[$t423 + 1] = chr(($t424 >> 8) & 255); $__hbM[$t423 + 2] = chr(($t424 >> 16) & 255); $__hbM[$t423 + 3] = chr(($t424 >> 24) & 255);
$l8 = ($l7 + $l8) & 0xFFFFFFFF;
$l7 = ($l7 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
$t425 = $l11;
if ($t425) { break 1; }
$t426 = f2645(1106764, ($l5 + 220) & 0xFFFFFFFF);
$t427 = ($t426 === 0);
if ($t427) { break 2; }
} while (false);
$t428 = $l5 + 236; $t429 = $l3; if ($t428 + 1 > $__hbN) __oob($t428);
$__hbM[$t428] = chr($t429 & 255);
$t430 = $l5 + 232; $t431 = $l6; if ($t430 + 4 > $__hbN) __oob($t430);
$__hbM[$t430] = chr($t431 & 255); $__hbM[$t430 + 1] = chr(($t431 >> 8) & 255); $__hbM[$t430 + 2] = chr(($t431 >> 16) & 255); $__hbM[$t430 + 3] = chr(($t431 >> 24) & 255);
$t432 = $l5 + 228; $t433 = $l7; if ($t432 + 4 > $__hbN) __oob($t432);
$__hbM[$t432] = chr($t433 & 255); $__hbM[$t432 + 1] = chr(($t433 >> 8) & 255); $__hbM[$t432 + 2] = chr(($t433 >> 16) & 255); $__hbM[$t432 + 3] = chr(($t433 >> 24) & 255);
$t434 = $l5 + 224; $t435 = $l8; if ($t434 + 4 > $__hbN) __oob($t434);
$__hbM[$t434] = chr($t435 & 255); $__hbM[$t434 + 1] = chr(($t435 >> 8) & 255); $__hbM[$t434 + 2] = chr(($t435 >> 16) & 255); $__hbM[$t434 + 3] = chr(($t435 >> 24) & 255);
f2757(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
continue 2;
} while (false);
$t436 = $l5 + 236; $t437 = $l3; if ($t436 + 1 > $__hbN) __oob($t436);
$__hbM[$t436] = chr($t437 & 255);
$t438 = $l5 + 228; $t439 = $l7; if ($t438 + 4 > $__hbN) __oob($t438);
$__hbM[$t438] = chr($t439 & 255); $__hbM[$t438 + 1] = chr(($t439 >> 8) & 255); $__hbM[$t438 + 2] = chr(($t439 >> 16) & 255); $__hbM[$t438 + 3] = chr(($t439 >> 24) & 255);
$t440 = $l5 + 224; $t441 = $l8; if ($t440 + 4 > $__hbN) __oob($t440);
$__hbM[$t440] = chr($t441 & 255); $__hbM[$t440 + 1] = chr(($t441 >> 8) & 255); $__hbM[$t440 + 2] = chr(($t441 >> 16) & 255); $__hbM[$t440 + 3] = chr(($t441 >> 24) & 255);
$t442 = $l5 + 232; $t443 = (((($l6 + 4294901760) & 0xFFFFFFFF) >> (10 & 31)) + 55296) & 0xFFFFFFFF; if ($t442 + 4 > $__hbN) __oob($t442);
$__hbM[$t442] = chr($t443 & 255); $__hbM[$t442 + 1] = chr(($t443 >> 8) & 255); $__hbM[$t442 + 2] = chr(($t443 >> 16) & 255); $__hbM[$t442 + 3] = chr(($t443 >> 24) & 255);
f2757(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$t444 = $l5 + 236; $t445 = $l3; if ($t444 + 1 > $__hbN) __oob($t444);
$__hbM[$t444] = chr($t445 & 255);
$t446 = $l5 + 232; $t447 = ($l6 & 1023) | 56320; if ($t446 + 4 > $__hbN) __oob($t446);
$__hbM[$t446] = chr($t447 & 255); $__hbM[$t446 + 1] = chr(($t447 >> 8) & 255); $__hbM[$t446 + 2] = chr(($t447 >> 16) & 255); $__hbM[$t446 + 3] = chr(($t447 >> 24) & 255);
$t448 = $l5 + 228; $t449 = $l7; if ($t448 + 4 > $__hbN) __oob($t448);
$__hbM[$t448] = chr($t449 & 255); $__hbM[$t448 + 1] = chr(($t449 >> 8) & 255); $__hbM[$t448 + 2] = chr(($t449 >> 16) & 255); $__hbM[$t448 + 3] = chr(($t449 >> 24) & 255);
$t450 = $l5 + 224; $t451 = $l8; if ($t450 + 4 > $__hbN) __oob($t450);
$__hbM[$t450] = chr($t451 & 255); $__hbM[$t450 + 1] = chr(($t451 >> 8) & 255); $__hbM[$t450 + 2] = chr(($t451 >> 16) & 255); $__hbM[$t450 + 3] = chr(($t451 >> 24) & 255);
f2757(($l5 + 208) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967295;
$t452 = $l5 + 212; if ($t452 + 4 > $__hbN) __oob($t452);
$l7 = unpack('V', $__hbM, $t452)[1];
$t453 = $l5 + 208; if ($t453 + 4 > $__hbN) __oob($t453);
$l8 = unpack('V', $__hbM, $t453)[1];
$t454 = ($l8 === 4294967295);
if ($t454) { break 1; }
$t455 = $l5 + 216; if ($t455 + 4 > $__hbN) __oob($t455);
$t456 = $l5 + 204; $t457 = unpack('V', $__hbM, $t455)[1]; if ($t456 + 4 > $__hbN) __oob($t456);
$__hbM[$t456] = chr($t457 & 255); $__hbM[$t456 + 1] = chr(($t457 >> 8) & 255); $__hbM[$t456 + 2] = chr(($t457 >> 16) & 255); $__hbM[$t456 + 3] = chr(($t457 >> 24) & 255);
$t458 = $l5 + 200; $t459 = $l7; if ($t458 + 4 > $__hbN) __oob($t458);
$__hbM[$t458] = chr($t459 & 255); $__hbM[$t458 + 1] = chr(($t459 >> 8) & 255); $__hbM[$t458 + 2] = chr(($t459 >> 16) & 255); $__hbM[$t458 + 3] = chr(($t459 >> 24) & 255);
$t460 = $l5 + 196; $t461 = $l8; if ($t460 + 4 > $__hbN) __oob($t460);
$__hbM[$t460] = chr($t461 & 255); $__hbM[$t460 + 1] = chr(($t461 >> 8) & 255); $__hbM[$t460 + 2] = chr(($t461 >> 16) & 255); $__hbM[$t460 + 3] = chr(($t461 >> 24) & 255);
do {
$t462 = f2744(($l5 + 168) & 0xFFFFFFFF, 96);
$t463 = $t462;
if ($t463) { break 1; }
$t464 = $l5 + 192; if ($t464 + 4 > $__hbN) __oob($t464);
$t465 = $l5 + 180; if ($t465 + 4 > $__hbN) __oob($t465);
f2786(($l5 + 40) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t464)[1]) + (unpack('V', $__hbM, $t465)[1])) & 0xFFFFFFFF);
$t466 = $l5 + 40; if ($t466 + 4 > $__hbN) __oob($t466);
$t467 = $l5 + 44; if ($t467 + 4 > $__hbN) __oob($t467);
$t468 = f2753(unpack('V', $__hbM, $t466)[1], unpack('V', $__hbM, $t467)[1]);
$l7 = $t468;
f2662(($l5 + 196) & 0xFFFFFFFF);
$l6 = 4294967295;
break 2;
} while (false);
$t469 = $l5 + 192; if ($t469 + 4 > $__hbN) __oob($t469);
$l7 = unpack('V', $__hbM, $t469)[1];
$t470 = $l5 + 180; if ($t470 + 4 > $__hbN) __oob($t470);
$l8 = unpack('V', $__hbM, $t470)[1];
do {
$t471 = $l5 + 188; if ($t471 + 4 > $__hbN) __oob($t471);
$t472 = $l5 + 176; if ($t472 + 4 > $__hbN) __oob($t472);
$t473 = ((unpack('V', $__hbM, $t471)[1]) < (unpack('V', $__hbM, $t472)[1]));
if ($t473) { break 1; }
f2788(($l5 + 32) & 0xFFFFFFFF, $l8, $l7);
$t474 = $l5 + 204; if ($t474 + 4 > $__hbN) __oob($t474);
$l8 = unpack('V', $__hbM, $t474)[1];
$t475 = $l5 + 200; if ($t475 + 4 > $__hbN) __oob($t475);
$l7 = unpack('V', $__hbM, $t475)[1];
$t476 = $l5 + 196; if ($t476 + 4 > $__hbN) __oob($t476);
$l6 = unpack('V', $__hbM, $t476)[1];
break 3;
} while (false);
f2786(($l5 + 24) & 0xFFFFFFFF, ($l7 + $l8) & 0xFFFFFFFF);
$t477 = $l5 + 24; if ($t477 + 4 > $__hbN) __oob($t477);
$t478 = $l5 + 28; if ($t478 + 4 > $__hbN) __oob($t478);
$t479 = f2753(unpack('V', $__hbM, $t477)[1], unpack('V', $__hbM, $t478)[1]);
$l7 = $t479;
f2662(($l5 + 196) & 0xFFFFFFFF);
} while (false);
} while (false);
f2660(($l5 + 168) & 0xFFFFFFFF);
$t480 = ($l6 !== 4294967295);
if ($t480) { break 2; }
$t481 = $l0; $t482 = 4294967295; if ($t481 + 4 > $__hbN) __oob($t481);
$__hbM[$t481] = chr($t482 & 255); $__hbM[$t481 + 1] = chr(($t482 >> 8) & 255); $__hbM[$t481 + 2] = chr(($t482 >> 16) & 255); $__hbM[$t481 + 3] = chr(($t482 >> 24) & 255);
} while (false);
$t483 = $l0 + 4; $t484 = $l7; if ($t483 + 4 > $__hbN) __oob($t483);
$__hbM[$t483] = chr($t484 & 255); $__hbM[$t483 + 1] = chr(($t484 >> 8) & 255); $__hbM[$t483 + 2] = chr(($t484 >> 16) & 255); $__hbM[$t483 + 3] = chr(($t484 >> 24) & 255);
break 2;
} while (false);
$t485 = $l0 + 24; $t486 = $l4; if ($t485 + 4 > $__hbN) __oob($t485);
$__hbM[$t485] = chr($t486 & 255); $__hbM[$t485 + 1] = chr(($t486 >> 8) & 255); $__hbM[$t485 + 2] = chr(($t486 >> 16) & 255); $__hbM[$t485 + 3] = chr(($t486 >> 24) & 255);
$t487 = $l0 + 20; $t488 = 0; if ($t487 + 4 > $__hbN) __oob($t487);
$__hbM[$t487] = chr($t488 & 255); $__hbM[$t487 + 1] = chr(($t488 >> 8) & 255); $__hbM[$t487 + 2] = chr(($t488 >> 16) & 255); $__hbM[$t487 + 3] = chr(($t488 >> 24) & 255);
$t489 = $l0 + 16; $t490 = $l2; if ($t489 + 4 > $__hbN) __oob($t489);
$__hbM[$t489] = chr($t490 & 255); $__hbM[$t489 + 1] = chr(($t490 >> 8) & 255); $__hbM[$t489 + 2] = chr(($t490 >> 16) & 255); $__hbM[$t489 + 3] = chr(($t490 >> 24) & 255);
$t491 = $l0 + 12; $t492 = $l1; if ($t491 + 4 > $__hbN) __oob($t491);
$__hbM[$t491] = chr($t492 & 255); $__hbM[$t491 + 1] = chr(($t492 >> 8) & 255); $__hbM[$t491 + 2] = chr(($t492 >> 16) & 255); $__hbM[$t491 + 3] = chr(($t492 >> 24) & 255);
$t493 = $l0 + 8; $t494 = $l8; if ($t493 + 4 > $__hbN) __oob($t493);
$__hbM[$t493] = chr($t494 & 255); $__hbM[$t493 + 1] = chr(($t494 >> 8) & 255); $__hbM[$t493 + 2] = chr(($t494 >> 16) & 255); $__hbM[$t493 + 3] = chr(($t494 >> 24) & 255);
$t495 = $l0 + 4; $t496 = $l7; if ($t495 + 4 > $__hbN) __oob($t495);
$__hbM[$t495] = chr($t496 & 255); $__hbM[$t495 + 1] = chr(($t496 >> 8) & 255); $__hbM[$t495 + 2] = chr(($t496 >> 16) & 255); $__hbM[$t495 + 3] = chr(($t496 >> 24) & 255);
$t497 = $l0; $t498 = $l6; if ($t497 + 4 > $__hbN) __oob($t497);
$__hbM[$t497] = chr($t498 & 255); $__hbM[$t497 + 1] = chr(($t498 >> 8) & 255); $__hbM[$t497 + 2] = chr(($t498 >> 16) & 255); $__hbM[$t497 + 3] = chr(($t498 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 240) & 0xFFFFFFFF;
}

function f2684($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
$t0 = 0 + 1106080; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 40; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = 0 + 1106072; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2 + 32; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$l4 = 0;
do {
do {
do {
do {
while (true) {
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 24; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 48; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
f2687($l1);
$t12 = $l1 + 24; if ($t12 + 4 > $__hbN) __oob($t12);
$l7 = unpack('V', $__hbM, $t12)[1];
$t13 = f2620(($l2 + 32) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t14 = $t13;
if ($t14) { break 3; }
do {
do {
do {
do {
do {
do {
$l8 = ((((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5) + 4294967196) & 0xFFFFFFFF;
$t15 = ($l8 > 21);
if ($t15) { break 1; }
$t16 = ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 2523689) === 0);
if ($t16) { break 1; }
$t17 = ($l5 + 4294967179) & 0xFFFFFFFF;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 3; } else { break 5; }
} while (false);
$t18 = $l1 + 28; if ($t18 + 4 > $__hbN) __oob($t18);
$l5 = unpack('V', $__hbM, $t18)[1];
f2688(($l2 + 16) & 0xFFFFFFFF, $l1, $l6, $l7);
$t19 = $l2 + 16; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 52; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 72; $t23 = 14; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 64; $t25 = 14; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 60; $t27 = 1106860; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 68; $t29 = ($l2 + 52) & 0xFFFFFFFF; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1062381, ($l2 + 60) & 0xFFFFFFFF);
$t30 = f2632(($l2 + 76) & 0xFFFFFFFF);
$t31 = f2628($t30, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t31;
f2611(($l2 + 60) & 0xFFFFFFFF, 1106396, 8, 1106868, 2);
$t32 = $l2 + 92; $t33 = 121; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 88; $t35 = ($l2 + 60) & 0xFFFFFFFF; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1049555, ($l2 + 88) & 0xFFFFFFFF);
f1769(($l2 + 60) & 0xFFFFFFFF);
$t36 = f2765($l5, ($l2 + 76) & 0xFFFFFFFF);
$l5 = $t36;
break 9;
} while (false);
$t37 = f2620(($l2 + 32) & 0xFFFFFFFF, 1106380);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
$t39 = $l1 + 28; if ($t39 + 4 > $__hbN) __oob($t39);
$l5 = unpack('V', $__hbM, $t39)[1];
$t40 = f2690(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t40;
break 8;
} while (false);
$t41 = f2620(($l2 + 32) & 0xFFFFFFFF, 1106384);
$t42 = $t41;
if ($t42) { break 3; }
$l3 = 1;
} while (false);
$l4 = 1;
} while (false);
$t43 = f2691(($l2 + 32) & 0xFFFFFFFF, $l5);
continue 2;
} while (false);
break;
}
$t44 = $l1 + 28; if ($t44 + 4 > $__hbN) __oob($t44);
$l5 = unpack('V', $__hbM, $t44)[1];
$t45 = f2690(($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$l5 = $t45;
break 3;
} while (false);
$t46 = $l0 + 2; $t47 = $l3; if ($t46 + 1 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255);
$t48 = $l0 + 1; $t49 = $l4; if ($t48 + 1 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255);
$t50 = $l0; $t51 = 0; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
break 3;
} while (false);
$t52 = $l1 + 28; if ($t52 + 4 > $__hbN) __oob($t52);
$l5 = unpack('V', $__hbM, $t52)[1];
f2688(($l2 + 8) & 0xFFFFFFFF, $l1, $l6, $l7);
$t53 = $l2 + 8; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l2 + 88; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l2 + 72; $t57 = 14; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 64; $t59 = 14; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 60; $t61 = 1106860; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 68; $t63 = ($l2 + 88) & 0xFFFFFFFF; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
f2689(($l2 + 76) & 0xFFFFFFFF, 1062409, ($l2 + 60) & 0xFFFFFFFF);
$t64 = f2632(($l2 + 76) & 0xFFFFFFFF);
$t65 = f2628($t64, ($l5 + $l6) & 0xFFFFFFFF, ($l5 + $l7) & 0xFFFFFFFF);
$t66 = f2633($t65, 1107002, 25);
$l5 = $t66;
} while (false);
$t67 = $l0; $t68 = 1; if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l0 + 4; $t70 = $l5; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
f2692(($l2 + 32) & 0xFFFFFFFF);
f2662($l1);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

