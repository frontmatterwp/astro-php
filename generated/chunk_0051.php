<?php
namespace AstroPHP\Internal\Generated;
function f1402($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f2542(($l4 + 88) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 88; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 92; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f2784(($l4 + 80) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], $l2, $l3);
do {
$t2 = $l4 + 84; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l5 === 0);
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l4 + 80; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l3 = ord($__astroPHP_M[$t5]);
$t6 = ($l3 === 33);
if ($t6) { break 1; }
$t7 = ($l3 === 42);
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l1 + 15; $t9 = 1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
break 3;
} while (false);
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 0);
if ($t11) { break 1; }
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = ($l5 === $l3);
if ($t12) { break 3; }
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 42);
if ($t14) { continue 1; }
break;
}
do {
$t15 = ($l5 < 9);
if ($t15) { break 1; }
$t16 = $l4 + 108; $t17 = 64; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l4 + 100; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 96; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 104; $t23 = ($l6 + 4294967288) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
f1403(($l4 + 72) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t24 = $l4 + 72; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 1);
if ($t25) { break 2; }
do {
do {
do {
$t26 = $l4 + 76; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l2) & 0xFFFFFFFF;
$t27 = (($l3 + 1) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) + 4294967188) & 0xFFFFFFFF;
if ($t28 === 0) { break 2; } elseif ($t28 === 1) { continue 4; } elseif ($t28 === 2) { continue 4; } elseif ($t28 === 3) { continue 4; } elseif ($t28 === 4) { break 1; } else { continue 4; }
} while (false);
$t29 = (($l3 + 2) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = (($l3 + 8) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (($l3 + 6) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$t32 = (((unpack('V', $__astroPHP_M, $t29)[1]) | (((ord($__astroPHP_M[$t30])) << (48 & 63)) | (((ord($__astroPHP_M[$t31]) | (ord($__astroPHP_M[$t31 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t32) { continue 3; }
break 2;
} while (false);
$t33 = (($l3 + 2) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (($l3 + 6) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t33)[1]) | (((ord($__astroPHP_M[$t34]) | (ord($__astroPHP_M[$t34 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t35) { continue 2; }
} while (false);
break;
}
$t36 = $l1 + 15; $t37 = 3; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
break 3;
} while (false);
$t38 = $l1 + 15; $t39 = 2; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
break 2;
} while (false);
$l3 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t40 = ($l5 === $l3);
if ($t40) { break 6; }
do {
do {
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$t41 = $l6; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l7 = ord($__astroPHP_M[$t41]);
$t42 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t42) { break 1; }
$t43 = ((($l7 + 4294967284) & 0xFFFFFFFF) < 2);
if ($t43) { break 1; }
do {
do {
$t44 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t44 === 0) { break 3; } elseif ($t44 === 1) { break 2; } elseif ($t44 === 2) { break 2; } elseif ($t44 === 3) { break 8; } else { break 1; }
} while (false);
do {
$t45 = ($l7 + 4294967178) & 0xFFFFFFFF;
if ($t45 === 0) { break 4; } elseif ($t45 === 1) { break 7; } else { break 1; }
} while (false);
$t46 = ($l7 === 64);
if ($t46) { break 5; }
$t47 = ($l7 === 99);
if ($t47) { break 3; }
$t48 = ($l7 === 105);
if ($t48) { break 3; }
$t49 = ($l7 === 110);
if ($t49) { break 3; }
} while (false);
$t50 = ($l5 < 9);
if ($t50) { break 8; }
$t51 = $l4 + 108; $t52 = 64; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l4 + 100; $t54 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4 + 96; $t56 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 104; $t58 = ((($l2 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
f1403($l4, ($l4 + 96) & 0xFFFFFFFF);
$t59 = $l4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ((unpack('V', $__astroPHP_M, $t59)[1]) !== 1);
if ($t60) { break 9; }
do {
do {
do {
$t61 = $l4 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l3 = ((unpack('V', $__astroPHP_M, $t61)[1]) + $l2) & 0xFFFFFFFF;
$t62 = (($l3 + 1) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) + 4294967188) & 0xFFFFFFFF;
if ($t63 === 0) { break 2; } elseif ($t63 === 1) { continue 4; } elseif ($t63 === 2) { continue 4; } elseif ($t63 === 3) { continue 4; } elseif ($t63 === 4) { break 1; } else { continue 4; }
} while (false);
$t64 = (($l3 + 2) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = (($l3 + 8) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$t66 = (($l3 + 6) & 0xFFFFFFFF); if ($t66 < 0 || $t66 + 2 > $__astroPHP_N) __oob($t66);
$t67 = (((unpack('V', $__astroPHP_M, $t64)[1]) | (((ord($__astroPHP_M[$t65])) << (48 & 63)) | (((ord($__astroPHP_M[$t66]) | (ord($__astroPHP_M[$t66 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t67) { continue 3; }
break 2;
} while (false);
$t68 = (($l3 + 2) & 0xFFFFFFFF); if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = (($l3 + 6) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 2 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t68)[1]) | (((ord($__astroPHP_M[$t69]) | (ord($__astroPHP_M[$t69 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t70) { continue 2; }
} while (false);
break;
}
$t71 = $l1 + 15; $t72 = 1; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
break 8;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f678(($l4 + 64) & 0xFFFFFFFF, $l3, $l2, $l5, 1068352);
do {
$t73 = $l4 + 64; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l4 + 68; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l6 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = f2838($l7, $l6, 1068368, 9);
$t76 = $t75;
if ($t76) { break 1; }
$t77 = f2838($l7, $l6, 1068377, 9);
$t78 = $t77;
if ($t78) { break 1; }
$t79 = f2838($l7, $l6, 1068386, 13);
$t80 = $t79;
if ($t80) { break 1; }
$t81 = f2838($l7, $l6, 1068399, 15);
$t82 = ($t81 === 0);
if ($t82) { break 5; }
} while (false);
$t83 = $l1 + 15; $t84 = 8; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
break 5;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t85 = ($l3 >= $l5);
if ($t85) { break 4; }
f678(($l4 + 48) & 0xFFFFFFFF, $l3, $l2, $l5, 1068260);
do {
$t86 = $l4 + 48; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l4 + 52; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = f2838(unpack('V', $__astroPHP_M, $t86)[1], unpack('V', $__astroPHP_M, $t87)[1], 1068276, 4);
$t89 = $t88;
if ($t89) { break 1; }
f678(($l4 + 40) & 0xFFFFFFFF, $l3, $l2, $l5, 1068280);
do {
$t90 = $l4 + 40; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l4 + 44; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = f2838(unpack('V', $__astroPHP_M, $t90)[1], unpack('V', $__astroPHP_M, $t91)[1], 1068296, 7);
$t93 = $t92;
if ($t93) { break 1; }
f678(($l4 + 32) & 0xFFFFFFFF, $l3, $l2, $l5, 1068304);
$t94 = $l4 + 32; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l4 + 36; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = f2838(unpack('V', $__astroPHP_M, $t94)[1], unpack('V', $__astroPHP_M, $t95)[1], 1068320, 8);
$t97 = ($t96 === 0);
if ($t97) { break 5; }
} while (false);
$t98 = $l1 + 15; $t99 = 1; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
break 5;
} while (false);
$t100 = $l1 + 15; $t101 = 7; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
break 4;
} while (false);
f678(($l4 + 56) & 0xFFFFFFFF, $l3, $l2, $l5, 1068328);
$t102 = $l4 + 56; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l4 + 60; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = f2838(unpack('V', $__astroPHP_M, $t102)[1], unpack('V', $__astroPHP_M, $t103)[1], 1068344, 7);
$t105 = ($t104 === 0);
if ($t105) { break 2; }
$t106 = ((($l3 + 7) & 0xFFFFFFFF) >= $l5);
if ($t106) { break 2; }
$t107 = (($l6 + 7) & 0xFFFFFFFF); if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$t108 = (((((ord($__astroPHP_M[$t107])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t108) { break 2; }
$t109 = $l1 + 15; $t110 = 6; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
do {
$t111 = ($l3 >= $l5);
if ($t111) { break 1; }
f678(($l4 + 24) & 0xFFFFFFFF, $l3, $l2, $l5, 1068416);
$t112 = $l4 + 24; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l4 + 28; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = f2838(unpack('V', $__astroPHP_M, $t112)[1], unpack('V', $__astroPHP_M, $t113)[1], 1068432, 2);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
f678(($l4 + 16) & 0xFFFFFFFF, ($l3 + 2) & 0xFFFFFFFF, $l2, $l5, 1068436);
do {
$t116 = $l4 + 16; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l3 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l4 + 20; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l7 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = f2838($l3, $l7, 1068452, 6);
$t119 = $t118;
if ($t119) { break 1; }
$t120 = f2838($l3, $l7, 1068458, 17);
$t121 = ($t120 === 0);
if ($t121) { break 2; }
$t122 = $l0 + 31; $t123 = 1; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
$t124 = $l1 + 15; $t125 = 5; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
break 3;
} while (false);
$t126 = $l0 + 30; $t127 = 1; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
$t128 = $l1 + 15; $t129 = 4; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255);
break 2;
} while (false);
$t130 = ($l5 < 9);
if ($t130) { break 1; }
$t131 = $l4 + 108; $t132 = 64; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
$t133 = $l4 + 100; $t134 = $l2; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l4 + 96; $t136 = $l2; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l4 + 104; $t138 = ((($l2 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
f1403(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t139 = $l4 + 8; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = ((unpack('V', $__astroPHP_M, $t139)[1]) !== 1);
if ($t140) { break 2; }
do {
do {
do {
$t141 = $l4 + 12; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l3 = ((unpack('V', $__astroPHP_M, $t141)[1]) + $l2) & 0xFFFFFFFF;
$t142 = (($l3 + 1) & 0xFFFFFFFF); if ($t142 < 0 || $t142 + 1 > $__astroPHP_N) __oob($t142);
$t143 = ((ord($__astroPHP_M[$t142])) + 4294967188) & 0xFFFFFFFF;
if ($t143 === 0) { break 2; } elseif ($t143 === 1) { continue 4; } elseif ($t143 === 2) { continue 4; } elseif ($t143 === 3) { continue 4; } elseif ($t143 === 4) { break 1; } else { continue 4; }
} while (false);
$t144 = (($l3 + 2) & 0xFFFFFFFF); if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = (($l3 + 8) & 0xFFFFFFFF); if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$t146 = (($l3 + 6) & 0xFFFFFFFF); if ($t146 < 0 || $t146 + 2 > $__astroPHP_N) __oob($t146);
$t147 = (((unpack('V', $__astroPHP_M, $t144)[1]) | (((ord($__astroPHP_M[$t145])) << (48 & 63)) | (((ord($__astroPHP_M[$t146]) | (ord($__astroPHP_M[$t146 + 1]) << 8))) << (32 & 63)))) === 28559206348186994);
if ($t147) { break 2; }
continue 3;
} while (false);
$t148 = (($l3 + 2) & 0xFFFFFFFF); if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = (($l3 + 6) & 0xFFFFFFFF); if ($t149 < 0 || $t149 + 2 > $__astroPHP_N) __oob($t149);
$t150 = (((unpack('V', $__astroPHP_M, $t148)[1]) | (((ord($__astroPHP_M[$t149]) | (ord($__astroPHP_M[$t149 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t150) { continue 2; }
} while (false);
break;
}
$t151 = $l1 + 15; $t152 = 1; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
} while (false);
$t153 = $l0 + 4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l2 = unpack('V', $__astroPHP_M, $t153)[1];
do {
do {
$t154 = $l0 + 8; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l3 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = ($l3 === 0);
if ($t155) { break 1; }
$l5 = ((($l2 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t156 = ($l5 === 0);
if ($t156) { break 1; }
$t157 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = $l5; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = ((unpack('V', $__astroPHP_M, $t157)[1]) <= (unpack('V', $__astroPHP_M, $t158)[1]));
if ($t159) { break 2; }
} while (false);
$t160 = $l1 + 14; if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$t161 = $l0 + 29; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$l7 = ((ord($__astroPHP_M[$t160])) & 4294967294) | (ord($__astroPHP_M[$t161]));
$t162 = $l1 + 14; $t163 = $l7; if ($t162 < 0 || $t162 + 1 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255);
$l5 = 0;
do {
$t164 = $l1 + 12; if ($t164 < 0 || $t164 + 1 > $__astroPHP_N) __oob($t164);
$t165 = ord($__astroPHP_M[$t164]);
if ($t165) { break 1; }
$t166 = $l1 + 14; $t167 = $l7 | 2; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
do {
$t168 = $l0 + 28; if ($t168 < 0 || $t168 + 1 > $__astroPHP_N) __oob($t168);
$t169 = ord($__astroPHP_M[$t168]);
if ($t169) { break 1; }
$t170 = $l0 + 32; if ($t170 < 0 || $t170 + 1 > $__astroPHP_N) __oob($t170);
$l5 = ord($__astroPHP_M[$t170]);
$t171 = ($l5 === 103);
if ($t171) { break 1; }
$t172 = ($l5 === 110);
if ($t172) { break 1; }
$t173 = $l0 + 24; $t174 = ($l3 + 1) & 0xFFFFFFFF; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
} while (false);
$l5 = 1;
$t175 = $l0 + 28; $t176 = 1; if ($t175 < 0 || $t175 + 1 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255);
} while (false);
$t177 = $l0 + 29; $t178 = $l5; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255);
do {
$t179 = $l0; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$t180 = ($l3 !== (unpack('V', $__astroPHP_M, $t179)[1]));
if ($t180) { break 1; }
f1330($l0);
$t181 = $l0 + 4; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l2 = unpack('V', $__astroPHP_M, $t181)[1];
} while (false);
$t182 = $l1; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$l8 = unpack('P', $__astroPHP_M, $t182)[1];
$l2 = ($l2 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t183 = $l1 + 8; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$t184 = $l2 + 8; $t185 = unpack('P', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
$t186 = $l2; $t187 = $l8; if ($t186 < 0 || $t186 + 8 > $__astroPHP_N) __oob($t186);
__st64($__astroPHP_M, $t186, $t187);
$t188 = $l0 + 8; $t189 = ($l3 + 1) & 0xFFFFFFFF; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1403($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f1407(($l2 + 8) & 0xFFFFFFFF, ord($__astroPHP_M[$t0]), unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$l3 = 1;
do {
do {
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) & 1;
if ($t4) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f1468($l4, unpack('V', $__astroPHP_M, $t6)[1]);
$l5 = $t7;
$t8 = $l1 + 4; $t9 = ($l4 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1404($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
f2834($l0, $l1, $l2 >> (2 & 31));
do {
$l3 = $l2 & 3;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2 & 60;
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
$l0 = ($l0 + $l4) & 0xFFFFFFFF;
do {
do {
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l3 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
$t3 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = $l0; $t5 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8)); if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l1; $t7 = $l3; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = (($l2 & 1) === 0);
if ($t8) { break 2; }
$l2 = 2;
} while (false);
$l0 = ($l0 + $l2) & 0xFFFFFFFF;
$t9 = $l0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l3 = ord($__astroPHP_M[$t9]);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = ord($__astroPHP_M[$t10]); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l2; $t14 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1405($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = (unpack('P', $__astroPHP_M, $t0)[1]) & -9187201950435737472;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = (((unpack('V', $__astroPHP_M, $t2)[1]) + ((((__ctz64($l4)) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF) & (unpack('V', $__astroPHP_M, $t3)[1]);
$l2 = 1;
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1406($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = ($l2 >= $l1);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l3 >= $l1);
if ($t1) { break 2; }
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t2 = ($l4 >= $l1);
if ($t2) { break 3; }
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t3 = ($l5 < $l1);
if ($t3) { break 4; }
f2967($l5, $l1, 1068540);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l2, $l1, 1068492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l3, $l1, 1068508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l4, $l1, 1068524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = (($l0 + $l3) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (($l0 + $l2) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (($l0 + $l4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = (($l0 + $l5) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
return (((((ord($__astroPHP_M[$t4])) << (8 & 31)) & 0xFFFFFFFF) | (ord($__astroPHP_M[$t5]))) | (((ord($__astroPHP_M[$t6])) << (16 & 31)) & 0xFFFFFFFF)) | (((ord($__astroPHP_M[$t7])) << (24 & 31)) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1407($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
break 2;
} while (false);
do {
do {
$t1 = f1468($l3, $l2);
$l5 = $t1;
$t2 = ($l5 > 3);
if ($t2) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t3 = ($l2 >= $l3);
if ($t3) { break 4; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ($l1 === (ord($__astroPHP_M[$t4])));
if ($t5) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = __mul32(($l1 & 255), 16843009);
$l7 = (unpack('V', $__astroPHP_M, $t6)[1]) ^ $l6;
$t7 = (((((16843008 - $l7) & 0xFFFFFFFF) | $l7) & 2155905152) === 2155905152);
if ($t7) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = ($l2 >= $l3);
if ($t8) { break 4; }
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ($l1 === (ord($__astroPHP_M[$t9])));
if ($t10) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = (($l2 & 4294967292) + 4) & 0xFFFFFFFF;
do {
$t11 = ($l5 > 8);
if ($t11) { break 1; }
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = ($l2 >= $l3);
if ($t12) { break 4; }
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ($l1 === (ord($__astroPHP_M[$t13])));
if ($t14) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = ($l2 > $l7);
if ($t15) { break 2; }
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = (unpack('V', $__astroPHP_M, $t16)[1]) ^ $l6;
$t17 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$t18 = (($l2 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = (unpack('V', $__astroPHP_M, $t18)[1]) ^ $l6;
$t19 = (((((16843008 - $l5) & 0xFFFFFFFF) | $l5) & 2155905152) !== 2155905152);
if ($t19) { break 2; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1 & 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t20 = ($l2 >= $l3);
if ($t20) { break 3; }
$t21 = $l2; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ($l1 === (ord($__astroPHP_M[$t21])));
if ($t22) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$t23 = $l0 + 4; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1408($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = ord($__astroPHP_M[$t0]);
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1089984; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 1089968; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = f2980($l1, unpack('V', $__astroPHP_M, $t1)[1], ord($__astroPHP_M[$t2]));
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1409($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
$t1 = $l3 + 18; $t2 = $l2; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
do {
$t3 = (($l2 & 65535) === 0);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l3 + 34; $t7 = $l2; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l3 + 32; $t9 = $l2; if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l3 + 24; $t11 = 17; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l3 + 20; $t13 = 1067564; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = 2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
f1429(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t14 = $l3 + 8; if ($t14 < 0 || $t14 + 2 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14]) | (ord($__astroPHP_M[$t14 + 1]) << 8))) & 1;
if ($t15) { continue 1; }
break;
}
do {
$t16 = $l2;
if ($t16) { break 1; }
$t17 = $l3 + 44; $t18 = 25; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 40; $t20 = ($l3 + 18) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
f743(($l3 + 20) & 0xFFFFFFFF, 1060289, ($l3 + 40) & 0xFFFFFFFF);
$t21 = f2765($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t21;
break 3;
} while (false);
$t22 = $l3 + 44; $t23 = 25; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 40; $t25 = ($l3 + 18) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
f743(($l3 + 20) & 0xFFFFFFFF, 1049529, ($l3 + 40) & 0xFFFFFFFF);
$t26 = f2765($l0, ($l3 + 20) & 0xFFFFFFFF);
$l0 = $t26;
break 2;
} while (false);
$t27 = f2633($l0, 1085952, 30);
$l0 = $t27;
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1410($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070922, 27);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1411($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073105, 87);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1412($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076020, 33);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1413($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1079343, 59);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079402, 31);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1414($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = (ord($__astroPHP_M[$t0])) ^ 128;
$t1 = (($l0 << (2 & 31)) & 0xFFFFFFFF) + 1088944; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 1088688; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = f2980($l1, unpack('V', $__astroPHP_M, $t1)[1], ord($__astroPHP_M[$t2]));
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

