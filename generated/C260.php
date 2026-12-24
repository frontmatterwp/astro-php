<?php
namespace AstroPHP\Internal\Generated;
final class C260 {
public static function f260($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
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
$l4 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
do {
do {
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 1;
$l6 = 0;
break 2;
} while (false);
$t2 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l6 = ord($__astroPHP_M[$t2]);
$t3 = $l4 + 80; $t4 = 1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 76; $t6 = ($l2 + $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 72; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 1;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l1 = $l1;
do {
do {
$t9 = $l4 + 80; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l7;
if ($t10) { break 1; }
C1764::f1764(($l4 + 64) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t11 = $l4 + 64; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l7 = ord($__astroPHP_M[$t11]);
$t12 = $l4 + 65; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l8 = ord($__astroPHP_M[$t12]);
break 2;
} while (false);
$t13 = $l4 + 80; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 72; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l8 = unpack('V', $__astroPHP_M, $t15)[1];
$l9 = ($l8 + $l7) & 0xFFFFFFFF;
$t16 = $l4 + 76; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l10 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l10;
$l10 = ($l10 - $l8) & 0xFFFFFFFF;
$l11 = (int)(($l7 < $l10));
$t18 = $l4 + 72; $t19 = ($l11) ? (($l9 + 1) & 0xFFFFFFFF) : $t17; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
do {
$t20 = ($l7 >= $l10);
if ($t20) { break 1; }
$t21 = $l9; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l8 = ord($__astroPHP_M[$t21]);
} while (false);
$l7 = $l11;
$l8 = $l8;
} while (false);
$l8 = $l8;
do {
$t22 = (($l7 & 1) === 0);
if ($t22) { break 1; }
$l1 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$l6 = ((($l6 << (1 & 31)) & 0xFFFFFFFF) + ($l8 & 255)) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = $l1;
$l6 = $l6;
} while (false);
$l9 = $l6;
$l12 = $l1;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t23 = ($l3 < 2);
if ($t23) { break 1; }
$t24 = $l2; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l1 = ord($__astroPHP_M[$t24]);
$t25 = $l4 + 70; $t26 = 0; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l2 + 1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l6 = ord($__astroPHP_M[$t27]);
$t28 = $l4 + 71; $t29 = 1; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
do {
do {
$t30 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l6);
$t31 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l1);
$t32 = (($t30 & 255) < ($t31 & 255));
if ($t32) { break 1; }
$l7 = $l1;
$l6 = $l6;
$l8 = 1;
$l10 = 0;
break 2;
} while (false);
$t33 = $l4 + 71; $t34 = 0; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l4 + 70; $t36 = 1; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$l7 = $l6;
$l6 = $l1;
$l8 = 0;
$l10 = 1;
} while (false);
$t37 = $l4 + 88; $t38 = 2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 80; $t40 = 1095216660480; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l4 + 72; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 76; $t44 = ($l2 + $l3) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l1 = $l7;
$l6 = $l6;
$l8 = $l8;
$l7 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l7;
$l7 = $l1;
$l1 = $l6;
$l6 = $l8;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l6;
$l10 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t45 = $l4 + 88; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1;
if ($t46) { break 1; }
do {
do {
$t47 = $l4 + 84; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1;
if ($t48) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t49 = $l4 + 84; $t50 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l8 = 0;
do {
$t51 = $l4 + 72; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l4 + 76; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l1 === (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
$t54 = $l4 + 72; $t55 = ($l1 + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l8 = $l1;
} while (false);
$l1 = 0;
$l8 = $l8;
$t56 = ($l8 === 0);
if ($t56) { break 1; }
$t57 = $l4 + 80; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l6 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l4 + 80; $t59 = ($l6 + 1) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l1 = $l8;
$l6 = $l6;
} while (false);
$l6 = $l6;
$l1 = $l1;
break 2;
} while (false);
$t60 = $l4 + 88; $t61 = 0; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C261::f261(($l4 + 56) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
$t62 = $l4 + 56; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l6 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l4 + 60; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l1 = unpack('V', $__astroPHP_M, $t63)[1];
} while (false);
$l6 = $l6;
$l1 = $l1;
$t64 = ($l1 === 0);
if ($t64) { break 2; }
$t65 = $l1; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l1 = ord($__astroPHP_M[$t65]);
$t66 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l1);
$t67 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l7);
$t68 = (($t66 & 255) < ($t67 & 255));
if ($t68) { break 4; }
$t69 = (($l1 & 255) === ($l7 & 255));
if ($t69) { continue 1; }
$t70 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l1);
$t71 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l10);
$t72 = (($t70 & 255) >= ($t71 & 255));
if ($t72) { continue 1; }
break;
}
$l8 = (($l6 > 255)) ? 2 : $l6;
$t73 = ($l6 >= 256);
if ($t73) { break 10; }
$t74 = $l4 + 71; $t75 = $l8; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$l1 = $l1;
$l6 = $l8;
continue 2;
} while (false);
break;
}
$t76 = (($l11 & 255) !== ($l13 & 255));
if ($t76) { break 4; }
C262::f262(1, ($l4 + 70) & 0xFFFFFFFF, ($l4 + 71) & 0xFFFFFFFF, 0, $l4, 1079104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l4 + 71; $t78 = $l11; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$l10 = (($l6 > 255)) ? 2 : $l6;
$t79 = ($l6 >= 256);
if ($t79) { break 6; }
$t80 = $l4 + 70; $t81 = $l10; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$l1 = $l1;
$l6 = $l7;
$l8 = $l11;
$l7 = $l10;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = $l3;
if ($t82) { break 2; }
$l6 = 15;
break 3;
} while (false);
$t83 = $l5 & 1;
if ($t83) { break 5; }
$t84 = C966::f966($l2, $l3);
$l16 = $t84;
C965::f965(($l4 + 48) & 0xFFFFFFFF, $l2, $l3, 0);
$t85 = $l4 + 52; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l6 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l4 + 48; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l1 = unpack('V', $__astroPHP_M, $t86)[1];
C965::f965(($l4 + 40) & 0xFFFFFFFF, $l2, $l3, 1);
$t87 = $l4 + 44; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l4 + 40; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l7 = unpack('V', $__astroPHP_M, $t88)[1];
$l8 = (int)(($l1 > $l7));
$l5 = ($l8) ? $l1 : $l7;
C964::f964(($l4 + 32) & 0xFFFFFFFF, $l2, $l3, ($l8) ? $l6 : (unpack('V', $__astroPHP_M, $t87)[1]), $l5);
$t89 = $l4 + 32; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l7 = unpack('V', $__astroPHP_M, $t89)[1];
$l1 = $l7;
$l6 = 16;
$l7 = $l7 & 4294967040;
$l5 = $l5;
$l16 = $l16;
$t90 = $l4 + 36; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l14 = unpack('V', $__astroPHP_M, $t90)[1];
break 6;
} while (false);
$t91 = $l2; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$l1 = ord($__astroPHP_M[$t91]);
$l6 = 17;
} while (false);
$l7 = 0;
break 4;
} while (false);
$t92 = $l4 + 94; $t93 = $l10; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
C1904::f1904(1079948, 43, ($l4 + 94) & 0xFFFFFFFF, 1080056, 1079136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t94 = $l4 + 94; $t95 = $l8; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
C1904::f1904(1079948, 43, ($l4 + 94) & 0xFFFFFFFF, 1080056, 1079120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l1 = $l11 & 255;
$t96 = ($l3 <= $l1);
if ($t96) { break 1; }
$t97 = (($l2 + $l1) & 0xFFFFFFFF); if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$l7 = ord($__astroPHP_M[$t97]);
$t98 = C973::f973(($l4 + 95) & 0xFFFFFFFF, $l7);
$t99 = (($t98 & 255) <= 250);
if ($t99) { break 2; }
$l6 = 16;
$l5 = 0;
break 3;
} while (false);
C1881::f1881($l1, $l3, 1078968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l13 & 255;
$t100 = ($l3 <= $l6);
if ($t100) { break 3; }
$t101 = (($l2 + $l6) & 0xFFFFFFFF); if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$l13 = ((((ord($__astroPHP_M[$t101])) << (24 & 31)) & 0xFFFFFFFF) | ((($l7 << (16 & 31)) & 0xFFFFFFFF) | (($l6 << (8 & 31)) & 0xFFFFFFFF))) | $l1;
$l6 = 18;
$l5 = 19;
} while (false);
$t102 = C966::f966($l2, $l3);
$l16 = $t102;
C965::f965(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 0);
$t103 = $l4 + 28; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l8 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = $l4 + 24; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l1 = unpack('V', $__astroPHP_M, $t104)[1];
C965::f965(($l4 + 16) & 0xFFFFFFFF, $l2, $l3, 1);
$t105 = $l4 + 20; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = $l4 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l10 = unpack('V', $__astroPHP_M, $t106)[1];
$l14 = (int)(($l1 > $l10));
$t107 = ($l14) ? $l8 : (unpack('V', $__astroPHP_M, $t105)[1]);
$l14 = ($l14) ? $l1 : $l10;
C964::f964(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $t107, $l14);
$t108 = $l4 + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l15 = unpack('V', $__astroPHP_M, $t108)[1];
$l1 = $l15;
$l6 = $l6;
$l8 = $l11;
$l10 = $l7;
$l11 = $l13;
$l13 = $l5;
$l7 = $l15 & 4294967040;
$l5 = $l14;
$l16 = $l16;
$t109 = $l4 + 12; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l14 = unpack('V', $__astroPHP_M, $t109)[1];
} while (false);
$t110 = $l0 + 64; $t111 = $l3; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 60; $t113 = $l2; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 56; $t115 = 0; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 48; $t117 = $l6; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 44; $t119 = $l12; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 40; $t121 = $l9; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 33; $t123 = $l8; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
$t124 = $l0 + 32; $t125 = $l10; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
$t126 = $l0 + 28; $t127 = $l11; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l0 + 24; $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l0 + 16; $t131 = $l5; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l0 + 8; $t133 = $l16; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$t134 = $l0 + 4; $t135 = $l14; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l7 | ($l1 & 255); if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1881::f1881($l6, $l3, 1081812);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
