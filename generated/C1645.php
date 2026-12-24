<?php
namespace AstroPHP\Internal\Generated;
final class C1645 {
public static function f1645($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l5 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l5 + 140; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 132; $t4 = 17179869184; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$l6 = ($l1 + $l2) & 0xFFFFFFFF;
$l7 = $l1;
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l7 = $l7;
$l9 = ($l7 + ((int)(($l7 !== $l6)))) & 0xFFFFFFFF;
do {
do {
$t5 = ($l7 !== $l6);
if ($t5) { break 1; }
$l7 = $l9;
$l9 = 4294967295;
break 2;
} while (false);
do {
$t6 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l10 = __s8_32(ord($__astroPHP_M[$t6]));
$t7 = (__s32($l10) <= __s32(4294967295));
if ($t7) { break 1; }
$l7 = $l9;
$l9 = $l10 & 255;
break 2;
} while (false);
$t8 = $l9; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l11 = (ord($__astroPHP_M[$t8])) & 63;
$l12 = $l10 & 31;
do {
$t9 = ($l10 > 4294967263);
if ($t9) { break 1; }
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$l9 = (($l12 << (6 & 31)) & 0xFFFFFFFF) | $l11;
break 2;
} while (false);
$t10 = $l9 + 1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l11 = (($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t10])) & 63);
do {
$t11 = ($l10 >= 4294967280);
if ($t11) { break 1; }
$l7 = ($l9 + 2) & 0xFFFFFFFF;
$l9 = $l11 | (($l12 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = ($l9 + 3) & 0xFFFFFFFF;
$t12 = $l9 + 2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l9 = ((($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t12])) & 63)) | ((($l12 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l10 = $l7;
$l7 = $l9;
$t13 = ($l7 === 4294967295);
if ($t13) { break 3; }
do {
do {
$t14 = ($l7 >= 128);
if ($t14) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t15 = ($l7 >= 2048);
if ($t15) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t16 = $l5 + 104; $t17 = 0; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l5 + 100; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 92; $t21 = $l8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l8 = ($l9 + $l8) & 0xFFFFFFFF;
$t22 = $l5 + 96; $t23 = $l8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C1714::f1714(($l5 + 132) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF, 0, $l3);
$l7 = $l10;
$l8 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t24 = $l2;
if ($t24) { break 1; }
$l7 = 4294967295;
break 2;
} while (false);
do {
$t25 = $l1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l7 = __s8_32(ord($__astroPHP_M[$t25]));
$t26 = (__s32($l7) <= __s32(4294967295));
if ($t26) { break 1; }
$l7 = $l7 & 255;
break 2;
} while (false);
$l6 = ($l1 + ((int)(($l2 !== 0)))) & 0xFFFFFFFF;
$t27 = $l6; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l8 = (ord($__astroPHP_M[$t27])) & 63;
$l9 = $l7 & 31;
do {
$t28 = ($l7 > 4294967263);
if ($t28) { break 1; }
$l7 = (($l9 << (6 & 31)) & 0xFFFFFFFF) | $l8;
break 2;
} while (false);
$t29 = $l6 + 1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l8 = (($l8 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t29])) & 63);
do {
$t30 = ($l7 >= 4294967280);
if ($t30) { break 1; }
$l7 = $l8 | (($l9 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = $l6 + 2; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l7 = ((($l8 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t31])) & 63)) | ((($l9 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l8 = ($l1 + $l2) & 0xFFFFFFFF;
$l22 = ($l3) ? 4294967296 : 0;
do {
$t32 = ($l7 !== 96);
if ($t32) { break 1; }
C1753::f1753(($l5 + 92) & 0xFFFFFFFF, $l1, $l8);
$t33 = $l5 + 104; $t34 = $l22; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l5 + 112; $t36 = 0; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
do {
do {
$t37 = $l5 + 100; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ((unpack('V', $__astroPHP_M, $t37)[1]) === 0);
if ($t38) { break 1; }
$t39 = $l5 + 96; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = (unpack('V', $__astroPHP_M, $t39)[1]); if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) !== 96);
if ($t41) { break 1; }
$t42 = $l5 + 112; $t43 = 4294967297; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l5 + 132; $t45 = 17179869184; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l23 = $l24;
$l6 = $l7;
$l24 = $l22;
$t46 = $l5 + 140; $t47 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l5 + 116; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l9 = unpack('V', $__astroPHP_M, $t48)[1];
do {
do {
do {
$t49 = $l5 + 112; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l5 + 100; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l7 >= $l8);
if ($t51) { break 1; }
do {
$t52 = $l5 + 96; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l3 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l10 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l10 === 92);
if ($t54) { break 1; }
$t55 = ($l10 !== 36);
if ($t55) { break 2; }
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t56 = ($l7 >= $l8);
if ($t56) { break 1; }
$t57 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 123);
if ($t58) { break 3; }
} while (false);
$t59 = $l5 + 112; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$t61 = $l5 + 116; $t62 = $l7; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l8 = 0;
$l22 = $l7 | 154618822656;
break 3;
} while (false);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t63 = $l5 + 112; $t64 = $l10; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l13 = ($l9 + 1) & 0xFFFFFFFF;
$t65 = $l5 + 116; $t66 = $l13; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l12 = 4294967295;
do {
$t67 = ($l10 >= $l8);
if ($t67) { break 1; }
$t68 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l12 = unpack('V', $__astroPHP_M, $t68)[1];
} while (false);
$l11 = 4294967295;
do {
$l12 = $l12;
$t69 = ($l12 === 4294967295);
if ($t69) { break 1; }
$t70 = C1715::f1715($l12);
$l11 = ($t70) ? $l12 : 4294967295;
} while (false);
do {
do {
do {
$l11 = $l11;
$t71 = ($l11 === 4294967295);
if ($t71) { break 1; }
$t72 = ($l10 >= $l8);
if ($t72) { break 2; }
do {
do {
$t73 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l8 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l8 >= 128);
if ($t74) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t75 = ($l8 >= 2048);
if ($t75) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l8 < 65536)) ? 3 : 4;
} while (false);
$t76 = $l5 + 112; $t77 = ($l7 + 2) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l5 + 116; $t79 = ($l8 + $l13) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 2;
} while (false);
$l11 = 4294967295;
do {
$l14 = (int)(($l10 >= $l8));
$t80 = $l14;
if ($t80) { break 1; }
$t81 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l11 = unpack('V', $__astroPHP_M, $t81)[1];
} while (false);
do {
do {
$l11 = $l11;
$t82 = ($l11 !== 4294967295);
if ($t82) { break 1; }
$l12 = 4294967295;
break 2;
} while (false);
do {
$t83 = C1715::f1715($l11);
$t84 = ($t83 === 0);
if ($t84) { break 1; }
$l12 = 4294967295;
break 2;
} while (false);
do {
$t85 = ((($l11 + 4294967248) & 0xFFFFFFFF) >= 10);
if ($t85) { break 1; }
$l12 = 4294967295;
break 2;
} while (false);
$l12 = 4294967295;
do {
do {
$t86 = ($l11 + 4294967286) & 0xFFFFFFFF;
if ($t86 === 0) { break 3; } elseif ($t86 === 1) { break 2; } elseif ($t86 === 2) { break 2; } elseif ($t86 === 3) { break 3; } else { break 1; }
} while (false);
$l12 = 4294967295;
do {
$t87 = ($l11 + 4294967179) & 0xFFFFFFFF;
if ($t87 === 0) { break 3; } elseif ($t87 === 1) { break 2; } elseif ($t87 === 2) { break 2; } elseif ($t87 === 3) { break 3; } else { break 1; }
} while (false);
$l12 = 4294967295;
$t88 = ((($l11 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t88) { break 2; }
} while (false);
$l12 = $l11;
} while (false);
do {
do {
$l11 = $l12;
$t89 = ($l11 === 4294967295);
if ($t89) { break 1; }
$t90 = $l14;
if ($t90) { break 2; }
do {
do {
$t91 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l8 >= 128);
if ($t92) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t93 = ($l8 >= 2048);
if ($t93) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l8 < 65536)) ? 3 : 4;
} while (false);
$t94 = $l5 + 112; $t95 = ($l7 + 2) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l5 + 116; $t97 = ($l8 + $l13) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t98 = $l14;
if ($t98) { break 1; }
do {
$t99 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l12 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l12 !== 48);
if ($t100) { break 1; }
$l10 = ($l7 + 2) & 0xFFFFFFFF;
$t101 = ($l10 >= $l8);
if ($t101) { break 4; }
$t102 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ((((unpack('V', $__astroPHP_M, $t102)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t103) { break 4; }
} while (false);
$l11 = 0;
$t104 = ($l12 !== 120);
if ($t104) { break 2; }
$l11 = ($l7 + 2) & 0xFFFFFFFF;
$t105 = $l5 + 112; $t106 = $l11; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l14 = ($l9 + 2) & 0xFFFFFFFF;
$t107 = $l5 + 116; $t108 = $l14; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$l10 = 4294967295;
do {
$l13 = (int)(($l11 >= $l8));
$t109 = $l13;
if ($t109) { break 1; }
$t110 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l10 = unpack('V', $__astroPHP_M, $t110)[1];
} while (false);
$l12 = 4294967295;
do {
$l10 = $l10;
$t111 = ($l10 === 4294967295);
if ($t111) { break 1; }
$l12 = ((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l10 : 4294967295;
} while (false);
do {
do {
$l10 = $l12;
$t112 = ($l10 !== 4294967295);
if ($t112) { break 1; }
$l7 = 0;
$l10 = 0;
break 2;
} while (false);
do {
$t113 = $l13;
if ($t113) { break 1; }
do {
do {
$t114 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l11 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l11 >= 128);
if ($t115) { break 1; }
$l11 = 1;
break 2;
} while (false);
do {
$t116 = ($l11 >= 2048);
if ($t116) { break 1; }
$l11 = 2;
break 2;
} while (false);
$l11 = (($l11 < 65536)) ? 3 : 4;
} while (false);
$t117 = $l5 + 112; $t118 = ($l7 + 3) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l5 + 116; $t120 = ($l11 + $l14) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
} while (false);
$l10 = (($l10 > 57)) ? ((((($l10 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l10 + 4294967248) & 0xFFFFFFFF);
$l7 = ($l10 << (4 & 31)) & 0xFFFFFFFF;
$l10 = (int)(($l10 < 16));
} while (false);
$l12 = $l10;
$l13 = $l7;
$l7 = 4294967295;
do {
$t121 = $l5 + 112; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l11 = unpack('V', $__astroPHP_M, $t121)[1];
$l14 = (int)(($l11 >= $l8));
$t122 = $l14;
if ($t122) { break 1; }
$t123 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l7 = unpack('V', $__astroPHP_M, $t123)[1];
} while (false);
$l10 = 4294967295;
do {
$l7 = $l7;
$t124 = ($l7 === 4294967295);
if ($t124) { break 1; }
$l10 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
do {
do {
$l7 = $l10;
$t125 = ($l7 !== 4294967295);
if ($t125) { break 1; }
$l10 = 0;
break 2;
} while (false);
do {
$t126 = $l14;
if ($t126) { break 1; }
do {
do {
$t127 = (($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l10 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = ($l10 >= 128);
if ($t128) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t129 = ($l10 >= 2048);
if ($t129) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l10 < 65536)) ? 3 : 4;
} while (false);
$t130 = $l5 + 112; $t131 = ($l11 + 1) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l5 + 116; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = $l5 + 116; $t134 = ((unpack('V', $__astroPHP_M, $t132)[1]) + $l10) & 0xFFFFFFFF; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
} while (false);
$l10 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$l7 = $l10;
$l10 = (int)(($l10 < 16));
} while (false);
$l7 = $l7;
do {
$t135 = $l12 & $l10;
if ($t135) { break 1; }
$t136 = $l5 + 116; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l5 + 104; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l7 = ((unpack('V', $__astroPHP_M, $t136)[1]) + (unpack('V', $__astroPHP_M, $t137)[1])) & 0xFFFFFFFF;
$t138 = C1716::f1716($l7, $l7);
$l10 = $t138;
$l11 = 2;
break 3;
} while (false);
$l10 = ($l7 + $l13) & 0xFFFFFFFF;
$l11 = 1;
break 2;
} while (false);
$l11 = 0;
} while (false);
$l12 = $l10;
$l7 = $l12;
$l10 = 2;
$t139 = $l11;
if ($t139 === 0) { break 3; } elseif ($t139 === 1) { break 6; } elseif ($t139 === 2) { break 2; } else { break 6; }
} while (false);
$t140 = $l5 + 112; $t141 = $l10; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l5 + 116; $t143 = ($l9 + 2) & 0xFFFFFFFF; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$l7 = 0;
$l10 = 0;
break 5;
} while (false);
$l7 = $l12;
$l10 = 254;
break 4;
} while (false);
$t144 = $l5 + 116; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l11 = unpack('V', $__astroPHP_M, $t144)[1];
do {
do {
$t145 = $l5 + 112; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l7 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = ($l7 >= $l8);
if ($t146) { break 1; }
$t147 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = ((unpack('V', $__astroPHP_M, $t147)[1]) !== 117);
if ($t148) { break 1; }
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t149 = $l5 + 112; $t150 = $l10; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$l14 = ($l11 + 1) & 0xFFFFFFFF;
$t151 = $l5 + 116; $t152 = $l14; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l12 = 4294967295;
do {
$l15 = (int)(($l10 < $l8));
$t153 = ($l15 === 0);
if ($t153) { break 1; }
$t154 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l12 = unpack('V', $__astroPHP_M, $t154)[1];
} while (false);
$l13 = 4294967295;
do {
$l12 = $l12;
$t155 = ($l12 === 4294967295);
if ($t155) { break 1; }
$l13 = ((($l12 > 96)) ? ((int)(($l12 < 103))) : ((($l12 > 64)) ? ((int)(($l12 < 71))) : ((int)(((($l12 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l12 : 4294967295;
} while (false);
do {
$l12 = $l13;
$t156 = ($l12 === 4294967295);
if ($t156) { break 1; }
$l16 = (($l12 > 57)) ? ((((($l12 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l12 + 4294967248) & 0xFFFFFFFF);
$t157 = ($l16 > 15);
if ($t157) { break 1; }
$l12 = $l14;
$l13 = $l10;
do {
$t158 = ($l10 >= $l8);
if ($t158) { break 1; }
do {
do {
$t159 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l12 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = ($l12 >= 128);
if ($t160) { break 1; }
$l12 = 1;
break 2;
} while (false);
do {
$t161 = ($l12 >= 2048);
if ($t161) { break 1; }
$l12 = 2;
break 2;
} while (false);
$l12 = (($l12 < 65536)) ? 3 : 4;
} while (false);
$l13 = ($l7 + 2) & 0xFFFFFFFF;
$t162 = $l5 + 112; $t163 = $l13; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$l12 = ($l12 + $l14) & 0xFFFFFFFF;
$t164 = $l5 + 116; $t165 = $l12; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$l12 = $l12;
$l13 = $l13;
} while (false);
$l17 = $l12;
$l12 = 4294967295;
do {
$l18 = $l13;
$l19 = (int)(($l18 >= $l8));
$t166 = $l19;
if ($t166) { break 1; }
$t167 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l12 = unpack('V', $__astroPHP_M, $t167)[1];
} while (false);
$l13 = 4294967295;
do {
$l12 = $l12;
$t168 = ($l12 === 4294967295);
if ($t168) { break 1; }
$l13 = ((($l12 > 96)) ? ((int)(($l12 < 103))) : ((($l12 > 64)) ? ((int)(($l12 < 71))) : ((int)(((($l12 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l12 : 4294967295;
} while (false);
$l12 = $l13;
$t169 = ($l12 === 4294967295);
if ($t169) { break 1; }
$l20 = (($l12 > 57)) ? ((((($l12 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l12 + 4294967248) & 0xFFFFFFFF);
$t170 = ($l20 > 15);
if ($t170) { break 1; }
do {
do {
$t171 = ($l19 === 0);
if ($t171) { break 1; }
$l12 = $l17;
$l13 = $l18;
break 2;
} while (false);
do {
do {
$t172 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l12 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = ($l12 >= 128);
if ($t173) { break 1; }
$l12 = 1;
break 2;
} while (false);
do {
$t174 = ($l12 >= 2048);
if ($t174) { break 1; }
$l12 = 2;
break 2;
} while (false);
$l12 = (($l12 < 65536)) ? 3 : 4;
} while (false);
$l13 = ($l18 + 1) & 0xFFFFFFFF;
$t175 = $l5 + 112; $t176 = $l13; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$l12 = ($l12 + $l17) & 0xFFFFFFFF;
$t177 = $l5 + 116; $t178 = $l12; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$l12 = $l12;
$l13 = $l13;
} while (false);
$l17 = $l12;
$l12 = 4294967295;
do {
$l18 = $l13;
$l19 = (int)(($l18 >= $l8));
$t179 = $l19;
if ($t179) { break 1; }
$t180 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l12 = unpack('V', $__astroPHP_M, $t180)[1];
} while (false);
$l13 = 4294967295;
do {
$l12 = $l12;
$t181 = ($l12 === 4294967295);
if ($t181) { break 1; }
$l13 = ((($l12 > 96)) ? ((int)(($l12 < 103))) : ((($l12 > 64)) ? ((int)(($l12 < 71))) : ((int)(((($l12 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l12 : 4294967295;
} while (false);
$l12 = $l13;
$t182 = ($l12 === 4294967295);
if ($t182) { break 1; }
$l21 = (($l12 > 57)) ? ((((($l12 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l12 + 4294967248) & 0xFFFFFFFF);
$t183 = ($l21 > 15);
if ($t183) { break 1; }
do {
do {
$t184 = ($l19 === 0);
if ($t184) { break 1; }
$l12 = $l17;
$l13 = $l18;
break 2;
} while (false);
do {
do {
$t185 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l12 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = ($l12 >= 128);
if ($t186) { break 1; }
$l12 = 1;
break 2;
} while (false);
do {
$t187 = ($l12 >= 2048);
if ($t187) { break 1; }
$l12 = 2;
break 2;
} while (false);
$l12 = (($l12 < 65536)) ? 3 : 4;
} while (false);
$l13 = ($l18 + 1) & 0xFFFFFFFF;
$t188 = $l5 + 112; $t189 = $l13; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$l12 = ($l12 + $l17) & 0xFFFFFFFF;
$t190 = $l5 + 116; $t191 = $l12; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$l12 = $l12;
$l13 = $l13;
} while (false);
$l19 = $l12;
$l12 = 4294967295;
do {
$l18 = $l13;
$l17 = (int)(($l18 >= $l8));
$t192 = $l17;
if ($t192) { break 1; }
$t193 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$l12 = unpack('V', $__astroPHP_M, $t193)[1];
} while (false);
$l13 = 4294967295;
do {
$l12 = $l12;
$t194 = ($l12 === 4294967295);
if ($t194) { break 1; }
$l13 = ((($l12 > 96)) ? ((int)(($l12 < 103))) : ((($l12 > 64)) ? ((int)(($l12 < 71))) : ((int)(((($l12 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l12 : 4294967295;
} while (false);
$l12 = $l13;
$t195 = ($l12 === 4294967295);
if ($t195) { break 1; }
$l12 = (($l12 > 57)) ? ((((($l12 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l12 + 4294967248) & 0xFFFFFFFF);
$t196 = ($l12 > 15);
if ($t196) { break 1; }
$l7 = $l12 | ((($l21 | ((($l20 << (4 & 31)) & 0xFFFFFFFF) | (($l16 << (8 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
do {
$t197 = $l17;
if ($t197) { break 1; }
do {
do {
$t198 = (($l3 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$l8 = unpack('V', $__astroPHP_M, $t198)[1];
$t199 = ($l8 >= 128);
if ($t199) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t200 = ($l8 >= 2048);
if ($t200) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l8 < 65536)) ? 3 : 4;
} while (false);
$t201 = $l5 + 112; $t202 = ($l18 + 1) & 0xFFFFFFFF; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l5 + 116; $t204 = ($l8 + $l19) & 0xFFFFFFFF; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
} while (false);
$t205 = $l5 + 124; $t206 = $l7; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l5 + 120; $t208 = 1; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
break 3;
} while (false);
$t209 = $l5 + 116; $t210 = $l14; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l5 + 112; $t212 = $l10; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
do {
$t213 = ($l15 === 0);
if ($t213) { break 1; }
$t214 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$t215 = ((unpack('V', $__astroPHP_M, $t214)[1]) !== 123);
if ($t215) { break 1; }
$t216 = $l5 + 116; $t217 = $l11; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l5 + 112; $t219 = $l7; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 2;
} while (false);
$t220 = $l5 + 104; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$l7 = unpack('V', $__astroPHP_M, $t220)[1];
$t221 = C1717::f1717(($l7 + $l9) & 0xFFFFFFFF, ($l7 + $l14) & 0xFFFFFFFF);
$l7 = $t221;
$t222 = $l5 + 120; $t223 = 2; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l5 + 124; $t225 = $l7; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroPHP_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroPHP_M[$t224 + 3] = chr(($t225 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t226 = $l5 + 112; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$l10 = unpack('V', $__astroPHP_M, $t226)[1];
$t227 = ($l10 >= $l8);
if ($t227) { break 1; }
$t228 = (($l3 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = ((unpack('V', $__astroPHP_M, $t228)[1]) !== 117);
if ($t229) { break 1; }
$l12 = ($l10 + 1) & 0xFFFFFFFF;
$t230 = $l5 + 112; $t231 = $l12; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l5 + 116; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l13 = unpack('V', $__astroPHP_M, $t232)[1];
$t233 = $l5 + 116; $t234 = ($l13 + 1) & 0xFFFFFFFF; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
do {
$t235 = ($l12 >= $l8);
if ($t235) { break 1; }
$t236 = (($l3 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$t237 = ((unpack('V', $__astroPHP_M, $t236)[1]) !== 123);
if ($t237) { break 1; }
$t238 = $l5 + 112; $t239 = ($l10 + 2) & 0xFFFFFFFF; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l5 + 116; $t241 = ($l13 + 2) & 0xFFFFFFFF; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255); $__astroPHP_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroPHP_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroPHP_M[$t240 + 3] = chr(($t241 >> 24) & 255);
C1718::f1718(($l5 + 120) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF, $l9);
$t242 = $l5 + 120; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l7 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = ($l7 === 2);
if ($t243) { break 4; }
do {
$t244 = ($l7 !== 1);
if ($t244) { break 1; }
$t245 = $l5 + 124; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$t246 = ((unpack('V', $__astroPHP_M, $t245)[1]) < 1114112);
if ($t246) { break 4; }
} while (false);
$t247 = $l5 + 104; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l7 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = $l5 + 116; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = C1717::f1717(($l7 + $l9) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t248)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t249;
$t250 = $l5 + 120; $t251 = 2; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l5 + 124; $t253 = $l7; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
break 4;
} while (false);
$t254 = $l5 + 116; $t255 = $l11; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$__astroPHP_M[$t254] = chr($t255 & 255); $__astroPHP_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroPHP_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroPHP_M[$t254 + 3] = chr(($t255 >> 24) & 255);
$t256 = $l5 + 112; $t257 = $l7; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255); $__astroPHP_M[$t256 + 1] = chr(($t257 >> 8) & 255); $__astroPHP_M[$t256 + 2] = chr(($t257 >> 16) & 255); $__astroPHP_M[$t256 + 3] = chr(($t257 >> 24) & 255);
} while (false);
$t258 = $l5 + 120; $t259 = 0; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
break 2;
} while (false);
do {
$t260 = $l5 + 112; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$l7 = unpack('V', $__astroPHP_M, $t260)[1];
$t261 = $l5 + 100; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$t262 = ($l7 >= (unpack('V', $__astroPHP_M, $t261)[1]));
if ($t262) { break 1; }
$t263 = $l5 + 96; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$t264 = (((unpack('V', $__astroPHP_M, $t263)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$t265 = ((unpack('V', $__astroPHP_M, $t264)[1]) !== 125);
if ($t265) { break 1; }
$t266 = $l5 + 112; $t267 = ($l7 + 1) & 0xFFFFFFFF; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$__astroPHP_M[$t266] = chr($t267 & 255); $__astroPHP_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroPHP_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroPHP_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$t268 = $l5 + 116; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$t269 = $l5 + 116; $t270 = ((unpack('V', $__astroPHP_M, $t268)[1]) + 1) & 0xFFFFFFFF; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
break 2;
} while (false);
$t271 = $l5 + 104; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l7 = unpack('V', $__astroPHP_M, $t271)[1];
$t272 = $l5 + 116; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$t273 = C1717::f1717(($l7 + $l9) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t272)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t273;
$t274 = $l5 + 120; $t275 = 2; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$__astroPHP_M[$t274] = chr($t275 & 255); $__astroPHP_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroPHP_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroPHP_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l5 + 124; $t277 = $l7; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$__astroPHP_M[$t276] = chr($t277 & 255); $__astroPHP_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroPHP_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroPHP_M[$t276 + 3] = chr(($t277 >> 24) & 255);
} while (false);
$t278 = $l5 + 124; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$l8 = unpack('V', $__astroPHP_M, $t278)[1];
$l10 = 255;
do {
do {
$t279 = $l5 + 120; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$t280 = unpack('V', $__astroPHP_M, $t279)[1];
if ($t280 === 0) { break 5; } elseif ($t280 === 1) { break 2; } elseif ($t280 === 2) { break 1; } else { break 2; }
} while (false);
$l7 = $l8;
$l10 = 254;
break 4;
} while (false);
$l7 = $l8;
$l10 = 1;
break 3;
} while (false);
$l7 = $l11;
$l10 = 0;
break 2;
} while (false);
$l7 = $l11;
$l10 = 0;
} while (false);
$l10 = $l10;
$l8 = $l10;
$l22 = $l24;
$l3 = $l7;
$l7 = $l3;
do {
do {
$t281 = ($l10 + 4294967042) & 0xFFFFFFFF;
if ($t281 === 0) { break 5; } elseif ($t281 === 1) { break 2; } else { break 1; }
} while (false);
$l8 = $l10;
$t282 = $l5 + 116; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$l22 = ($l3 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t282)[1]);
break 3;
} while (false);
$t283 = $l5 + 116; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$l12 = unpack('V', $__astroPHP_M, $t283)[1];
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
do {
do {
$t284 = $l5 + 112; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$l3 = unpack('V', $__astroPHP_M, $t284)[1];
$t285 = $l5 + 100; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$l7 = unpack('V', $__astroPHP_M, $t285)[1];
$t286 = ($l3 >= $l7);
if ($t286) { break 1; }
$t287 = $l5 + 96; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$l10 = unpack('V', $__astroPHP_M, $t287)[1];
$t288 = (($l10 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$t289 = ((unpack('V', $__astroPHP_M, $t288)[1]) !== 48);
if ($t289) { break 1; }
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t290 = $l5 + 112; $t291 = $l8; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$__astroPHP_M[$t290] = chr($t291 & 255); $__astroPHP_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroPHP_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroPHP_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$l13 = ($l12 + 1) & 0xFFFFFFFF;
$t292 = $l5 + 116; $t293 = $l13; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$__astroPHP_M[$t292] = chr($t293 & 255); $__astroPHP_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroPHP_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroPHP_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$l11 = 4294967295;
do {
$t294 = ($l8 >= $l7);
if ($t294) { break 1; }
$t295 = (($l10 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l11 = unpack('V', $__astroPHP_M, $t295)[1];
} while (false);
$l11 = $l11;
$t296 = ((($l11 + 4294967248) & 0xFFFFFFFF) < 10);
if ($t296) { break 2; }
$t297 = $l5 + 116; $t298 = $l12; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$__astroPHP_M[$t297] = chr($t298 & 255); $__astroPHP_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroPHP_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroPHP_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l5 + 112; $t300 = $l3; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$__astroPHP_M[$t299] = chr($t300 & 255); $__astroPHP_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroPHP_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroPHP_M[$t299 + 3] = chr(($t300 >> 24) & 255);
} while (false);
$l8 = 4294967295;
do {
$t301 = $l5 + 112; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$l10 = unpack('V', $__astroPHP_M, $t301)[1];
$l11 = (int)(($l10 >= $l7));
$t302 = $l11;
if ($t302) { break 1; }
$t303 = $l5 + 96; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$t304 = (((unpack('V', $__astroPHP_M, $t303)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$l8 = unpack('V', $__astroPHP_M, $t304)[1];
} while (false);
$l8 = $l8;
$t305 = ((($l8 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t305) { break 3; }
$t306 = $l11;
if ($t306) { break 4; }
$t307 = $l5 + 96; if ($t307 < 0 || $t307 + 4 > $__astroPHP_N) __oob($t307);
$l8 = unpack('V', $__astroPHP_M, $t307)[1];
$t308 = (($l8 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t308 < 0 || $t308 + 4 > $__astroPHP_N) __oob($t308);
$t309 = ((unpack('V', $__astroPHP_M, $t308)[1]) + 4294967179) & 0xFFFFFFFF;
if ($t309 === 0) { break 5; } elseif ($t309 === 1) { break 4; } elseif ($t309 === 2) { break 4; } elseif ($t309 === 3) { break 2; } else { break 4; }
} while (false);
do {
$t310 = ($l8 >= $l7);
if ($t310) { break 1; }
do {
do {
$t311 = (($l10 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$l7 = unpack('V', $__astroPHP_M, $t311)[1];
$t312 = ($l7 >= 128);
if ($t312) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t313 = ($l7 >= 2048);
if ($t313) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t314 = $l5 + 112; $t315 = ($l3 + 2) & 0xFFFFFFFF; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$__astroPHP_M[$t314] = chr($t315 & 255); $__astroPHP_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroPHP_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroPHP_M[$t314 + 3] = chr(($t315 >> 24) & 255);
$t316 = $l5 + 116; $t317 = ($l7 + $l13) & 0xFFFFFFFF; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$__astroPHP_M[$t316] = chr($t317 & 255); $__astroPHP_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroPHP_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroPHP_M[$t316 + 3] = chr(($t317 >> 24) & 255);
} while (false);
$t318 = $l5 + 124; $t319 = $l11; if ($t318 < 0 || $t318 + 4 > $__astroPHP_N) __oob($t318);
$__astroPHP_M[$t318] = chr($t319 & 255); $__astroPHP_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroPHP_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroPHP_M[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l5 + 120; $t321 = 1; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$__astroPHP_M[$t320] = chr($t321 & 255); $__astroPHP_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroPHP_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroPHP_M[$t320 + 3] = chr(($t321 >> 24) & 255);
break 12;
} while (false);
$t322 = $l5 + 112; $t323 = ($l10 + 1) & 0xFFFFFFFF; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255); $__astroPHP_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroPHP_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroPHP_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$t324 = $l5 + 116; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$l7 = ((unpack('V', $__astroPHP_M, $t324)[1]) + 1) & 0xFFFFFFFF;
$t325 = $l5 + 116; $t326 = $l7; if ($t325 < 0 || $t325 + 4 > $__astroPHP_N) __oob($t325);
$__astroPHP_M[$t325] = chr($t326 & 255); $__astroPHP_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroPHP_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroPHP_M[$t325 + 3] = chr(($t326 >> 24) & 255);
C1718::f1718(($l5 + 120) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF, $l7);
$t327 = $l5 + 120; if ($t327 < 0 || $t327 + 4 > $__astroPHP_N) __oob($t327);
$t328 = unpack('V', $__astroPHP_M, $t327)[1];
if ($t328 === 0) { break 4; } elseif ($t328 === 1) { break 10; } elseif ($t328 === 2) { break 11; } else { break 10; }
} while (false);
do {
$t329 = $l11;
if ($t329) { break 1; }
do {
do {
$t330 = $l5 + 96; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$t331 = (((unpack('V', $__astroPHP_M, $t330)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$l7 = unpack('V', $__astroPHP_M, $t331)[1];
$t332 = ($l7 >= 128);
if ($t332) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t333 = ($l7 >= 2048);
if ($t333) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t334 = $l5 + 112; $t335 = ($l10 + 1) & 0xFFFFFFFF; if ($t334 < 0 || $t334 + 4 > $__astroPHP_N) __oob($t334);
$__astroPHP_M[$t334] = chr($t335 & 255); $__astroPHP_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroPHP_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroPHP_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l5 + 116; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$t337 = $l5 + 116; $t338 = ((unpack('V', $__astroPHP_M, $t336)[1]) + $l7) & 0xFFFFFFFF; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$__astroPHP_M[$t337] = chr($t338 & 255); $__astroPHP_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroPHP_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroPHP_M[$t337 + 3] = chr(($t338 >> 24) & 255);
} while (false);
$t339 = $l5 + 124; $t340 = $l8; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$__astroPHP_M[$t339] = chr($t340 & 255); $__astroPHP_M[$t339 + 1] = chr(($t340 >> 8) & 255); $__astroPHP_M[$t339 + 2] = chr(($t340 >> 16) & 255); $__astroPHP_M[$t339 + 3] = chr(($t340 >> 24) & 255);
$t341 = $l5 + 120; $t342 = 1; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$__astroPHP_M[$t341] = chr($t342 & 255); $__astroPHP_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroPHP_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroPHP_M[$t341 + 3] = chr(($t342 >> 24) & 255);
break 10;
} while (false);
$t343 = $l5 + 120; $t344 = 0; if ($t343 < 0 || $t343 + 4 > $__astroPHP_N) __oob($t343);
$__astroPHP_M[$t343] = chr($t344 & 255); $__astroPHP_M[$t343 + 1] = chr(($t344 >> 8) & 255); $__astroPHP_M[$t343 + 2] = chr(($t344 >> 16) & 255); $__astroPHP_M[$t343 + 3] = chr(($t344 >> 24) & 255);
break 9;
} while (false);
$l13 = ($l10 + 1) & 0xFFFFFFFF;
$t345 = $l5 + 112; $t346 = $l13; if ($t345 < 0 || $t345 + 4 > $__astroPHP_N) __oob($t345);
$__astroPHP_M[$t345] = chr($t346 & 255); $__astroPHP_M[$t345 + 1] = chr(($t346 >> 8) & 255); $__astroPHP_M[$t345 + 2] = chr(($t346 >> 16) & 255); $__astroPHP_M[$t345 + 3] = chr(($t346 >> 24) & 255);
$t347 = $l5 + 116; if ($t347 < 0 || $t347 + 4 > $__astroPHP_N) __oob($t347);
$l15 = unpack('V', $__astroPHP_M, $t347)[1];
$l14 = ($l15 + 1) & 0xFFFFFFFF;
$t348 = $l5 + 116; $t349 = $l14; if ($t348 < 0 || $t348 + 4 > $__astroPHP_N) __oob($t348);
$__astroPHP_M[$t348] = chr($t349 & 255); $__astroPHP_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroPHP_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroPHP_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$l11 = 4294967295;
$t350 = ($l13 < $l7);
if ($t350) { break 2; }
break 3;
} while (false);
$t351 = $l5 + 120; $t352 = 515396075521; if ($t351 < 0 || $t351 + 8 > $__astroPHP_N) __oob($t351);
__st64($__astroPHP_M, $t351, $t352);
break 7;
} while (false);
$t353 = (($l8 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$l16 = unpack('V', $__astroPHP_M, $t353)[1];
$l11 = $l16;
$t354 = ($l16 !== 123);
if ($t354) { break 1; }
$t355 = $l5 + 112; $t356 = ($l10 + 2) & 0xFFFFFFFF; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$__astroPHP_M[$t355] = chr($t356 & 255); $__astroPHP_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroPHP_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroPHP_M[$t355 + 3] = chr(($t356 >> 24) & 255);
$t357 = $l5 + 116; $t358 = ($l15 + 2) & 0xFFFFFFFF; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$__astroPHP_M[$t357] = chr($t358 & 255); $__astroPHP_M[$t357 + 1] = chr(($t358 >> 8) & 255); $__astroPHP_M[$t357 + 2] = chr(($t358 >> 16) & 255); $__astroPHP_M[$t357 + 3] = chr(($t358 >> 24) & 255);
C1718::f1718(($l5 + 120) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF, $l14);
$t359 = $l5 + 120; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$t360 = unpack('V', $__astroPHP_M, $t359)[1];
if ($t360 === 0) { break 3; } elseif ($t360 === 1) { break 2; } elseif ($t360 === 2) { break 6; } else { break 2; }
} while (false);
$l11 = $l11;
$t361 = ($l11 === 4294967295);
if ($t361) { break 3; }
$t362 = (((($l11 > 96)) ? ((int)(($l11 < 103))) : ((($l11 > 64)) ? ((int)(($l11 < 71))) : ((int)(((($l11 + 4294967248) & 0xFFFFFFFF) < 10))))) !== 1);
if ($t362) { break 3; }
do {
do {
$t363 = ($l13 < $l7);
if ($t363) { break 1; }
$l10 = $l14;
$l11 = $l13;
break 2;
} while (false);
do {
do {
$t364 = (($l8 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$l11 = unpack('V', $__astroPHP_M, $t364)[1];
$t365 = ($l11 >= 128);
if ($t365) { break 1; }
$l11 = 1;
break 2;
} while (false);
do {
$t366 = ($l11 >= 2048);
if ($t366) { break 1; }
$l11 = 2;
break 2;
} while (false);
$l11 = (($l11 < 65536)) ? 3 : 4;
} while (false);
$l13 = ($l10 + 2) & 0xFFFFFFFF;
$t367 = $l5 + 112; $t368 = $l13; if ($t367 < 0 || $t367 + 4 > $__astroPHP_N) __oob($t367);
$__astroPHP_M[$t367] = chr($t368 & 255); $__astroPHP_M[$t367 + 1] = chr(($t368 >> 8) & 255); $__astroPHP_M[$t367 + 2] = chr(($t368 >> 16) & 255); $__astroPHP_M[$t367 + 3] = chr(($t368 >> 24) & 255);
$l10 = ($l11 + $l14) & 0xFFFFFFFF;
$t369 = $l5 + 116; $t370 = $l10; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$__astroPHP_M[$t369] = chr($t370 & 255); $__astroPHP_M[$t369 + 1] = chr(($t370 >> 8) & 255); $__astroPHP_M[$t369 + 2] = chr(($t370 >> 16) & 255); $__astroPHP_M[$t369 + 3] = chr(($t370 >> 24) & 255);
$l10 = $l10;
$l11 = $l13;
} while (false);
$l14 = $l10;
$l10 = 4294967295;
do {
$l11 = $l11;
$l13 = (int)(($l11 >= $l7));
$t371 = $l13;
if ($t371) { break 1; }
$t372 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t372 < 0 || $t372 + 4 > $__astroPHP_N) __oob($t372);
$l10 = unpack('V', $__astroPHP_M, $t372)[1];
} while (false);
$l10 = $l10;
$t373 = ($l10 === 4294967295);
if ($t373) { break 3; }
$t374 = (((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) !== 1);
if ($t374) { break 3; }
do {
do {
$t375 = ($l13 === 0);
if ($t375) { break 1; }
$l10 = $l14;
$l11 = $l11;
break 2;
} while (false);
do {
do {
$t376 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t376 < 0 || $t376 + 4 > $__astroPHP_N) __oob($t376);
$l10 = unpack('V', $__astroPHP_M, $t376)[1];
$t377 = ($l10 >= 128);
if ($t377) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t378 = ($l10 >= 2048);
if ($t378) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l10 < 65536)) ? 3 : 4;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t379 = $l5 + 112; $t380 = $l11; if ($t379 < 0 || $t379 + 4 > $__astroPHP_N) __oob($t379);
$__astroPHP_M[$t379] = chr($t380 & 255); $__astroPHP_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroPHP_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroPHP_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$l10 = ($l10 + $l14) & 0xFFFFFFFF;
$t381 = $l5 + 116; $t382 = $l10; if ($t381 < 0 || $t381 + 4 > $__astroPHP_N) __oob($t381);
$__astroPHP_M[$t381] = chr($t382 & 255); $__astroPHP_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroPHP_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroPHP_M[$t381 + 3] = chr(($t382 >> 24) & 255);
$l10 = $l10;
$l11 = $l11;
} while (false);
$l13 = $l10;
$l10 = 4294967295;
do {
$l11 = $l11;
$l14 = (int)(($l11 >= $l7));
$t383 = $l14;
if ($t383) { break 1; }
$t384 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t384 < 0 || $t384 + 4 > $__astroPHP_N) __oob($t384);
$l10 = unpack('V', $__astroPHP_M, $t384)[1];
} while (false);
$l10 = $l10;
$t385 = ($l10 === 4294967295);
if ($t385) { break 3; }
$t386 = (((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) !== 1);
if ($t386) { break 3; }
do {
do {
$t387 = ($l14 === 0);
if ($t387) { break 1; }
$l10 = $l13;
$l11 = $l11;
break 2;
} while (false);
do {
do {
$t388 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t388 < 0 || $t388 + 4 > $__astroPHP_N) __oob($t388);
$l10 = unpack('V', $__astroPHP_M, $t388)[1];
$t389 = ($l10 >= 128);
if ($t389) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t390 = ($l10 >= 2048);
if ($t390) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l10 < 65536)) ? 3 : 4;
} while (false);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t391 = $l5 + 112; $t392 = $l11; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$__astroPHP_M[$t391] = chr($t392 & 255); $__astroPHP_M[$t391 + 1] = chr(($t392 >> 8) & 255); $__astroPHP_M[$t391 + 2] = chr(($t392 >> 16) & 255); $__astroPHP_M[$t391 + 3] = chr(($t392 >> 24) & 255);
$l10 = ($l10 + $l13) & 0xFFFFFFFF;
$t393 = $l5 + 116; $t394 = $l10; if ($t393 < 0 || $t393 + 4 > $__astroPHP_N) __oob($t393);
$__astroPHP_M[$t393] = chr($t394 & 255); $__astroPHP_M[$t393 + 1] = chr(($t394 >> 8) & 255); $__astroPHP_M[$t393 + 2] = chr(($t394 >> 16) & 255); $__astroPHP_M[$t393 + 3] = chr(($t394 >> 24) & 255);
$l10 = $l10;
$l11 = $l11;
} while (false);
$l14 = $l10;
$l10 = 4294967295;
do {
$l11 = $l11;
$l13 = (int)(($l11 >= $l7));
$t395 = $l13;
if ($t395) { break 1; }
$t396 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t396 < 0 || $t396 + 4 > $__astroPHP_N) __oob($t396);
$l10 = unpack('V', $__astroPHP_M, $t396)[1];
} while (false);
$l10 = $l10;
$t397 = ($l10 === 4294967295);
if ($t397) { break 3; }
$t398 = (((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) !== 1);
if ($t398) { break 3; }
do {
$t399 = $l13;
if ($t399) { break 1; }
do {
do {
$t400 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t400 < 0 || $t400 + 4 > $__astroPHP_N) __oob($t400);
$l10 = unpack('V', $__astroPHP_M, $t400)[1];
$t401 = ($l10 >= 128);
if ($t401) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t402 = ($l10 >= 2048);
if ($t402) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l10 < 65536)) ? 3 : 4;
} while (false);
$t403 = $l5 + 112; $t404 = ($l11 + 1) & 0xFFFFFFFF; if ($t403 < 0 || $t403 + 4 > $__astroPHP_N) __oob($t403);
$__astroPHP_M[$t403] = chr($t404 & 255); $__astroPHP_M[$t403 + 1] = chr(($t404 >> 8) & 255); $__astroPHP_M[$t403 + 2] = chr(($t404 >> 16) & 255); $__astroPHP_M[$t403 + 3] = chr(($t404 >> 24) & 255);
$t405 = $l5 + 116; $t406 = ($l10 + $l14) & 0xFFFFFFFF; if ($t405 < 0 || $t405 + 4 > $__astroPHP_N) __oob($t405);
$__astroPHP_M[$t405] = chr($t406 & 255); $__astroPHP_M[$t405 + 1] = chr(($t406 >> 8) & 255); $__astroPHP_M[$t405 + 2] = chr(($t406 >> 16) & 255); $__astroPHP_M[$t405 + 3] = chr(($t406 >> 24) & 255);
} while (false);
$l10 = 4294967295;
do {
$t407 = $l5 + 112; if ($t407 < 0 || $t407 + 4 > $__astroPHP_N) __oob($t407);
$l11 = unpack('V', $__astroPHP_M, $t407)[1];
$t408 = ($l11 >= $l7);
if ($t408) { break 1; }
$t409 = (($l8 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t409 < 0 || $t409 + 4 > $__astroPHP_N) __oob($t409);
$l10 = unpack('V', $__astroPHP_M, $t409)[1];
} while (false);
$l7 = $l10;
$t410 = ($l7 === 4294967295);
if ($t410) { break 4; }
break 4;
} while (false);
$t411 = C1719::f1719(($l5 + 92) & 0xFFFFFFFF, 125);
$t412 = $t411;
if ($t412) { break 3; }
} while (false);
$t413 = $l5 + 120; $t414 = 502511173633; if ($t413 < 0 || $t413 + 8 > $__astroPHP_N) __oob($t413);
__st64($__astroPHP_M, $t413, $t414);
break 3;
} while (false);
$t415 = $l5 + 120; $t416 = 502511173633; if ($t415 < 0 || $t415 + 8 > $__astroPHP_N) __oob($t415);
__st64($__astroPHP_M, $t415, $t416);
break 2;
} while (false);
$t417 = $l5 + 116; $t418 = $l12; if ($t417 < 0 || $t417 + 4 > $__astroPHP_N) __oob($t417);
$__astroPHP_M[$t417] = chr($t418 & 255); $__astroPHP_M[$t417 + 1] = chr(($t418 >> 8) & 255); $__astroPHP_M[$t417 + 2] = chr(($t418 >> 16) & 255); $__astroPHP_M[$t417 + 3] = chr(($t418 >> 24) & 255);
$t419 = $l5 + 112; $t420 = $l3; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$__astroPHP_M[$t419] = chr($t420 & 255); $__astroPHP_M[$t419 + 1] = chr(($t420 >> 8) & 255); $__astroPHP_M[$t419 + 2] = chr(($t420 >> 16) & 255); $__astroPHP_M[$t419 + 3] = chr(($t420 >> 24) & 255);
$t421 = $l5 + 120; $t422 = 0; if ($t421 < 0 || $t421 + 4 > $__astroPHP_N) __oob($t421);
$__astroPHP_M[$t421] = chr($t422 & 255); $__astroPHP_M[$t421 + 1] = chr(($t422 >> 8) & 255); $__astroPHP_M[$t421 + 2] = chr(($t422 >> 16) & 255); $__astroPHP_M[$t421 + 3] = chr(($t422 >> 24) & 255);
} while (false);
$t423 = $l5 + 124; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$l7 = unpack('V', $__astroPHP_M, $t423)[1];
do {
do {
$t424 = $l5 + 120; if ($t424 < 0 || $t424 + 4 > $__astroPHP_N) __oob($t424);
$t425 = unpack('V', $__astroPHP_M, $t424)[1];
if ($t425 === 0) { break 3; } elseif ($t425 === 1) { break 2; } elseif ($t425 === 2) { break 1; } else { break 2; }
} while (false);
$l8 = 254;
$l22 = $l24;
$l7 = $l7;
break 4;
} while (false);
$l8 = 0;
$t426 = $l5 + 116; if ($t426 < 0 || $t426 + 4 > $__astroPHP_N) __oob($t426);
$l22 = ($l7 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t426)[1]);
break 2;
} while (false);
$t427 = $l5 + 116; if ($t427 < 0 || $t427 + 4 > $__astroPHP_N) __oob($t427);
$l8 = unpack('V', $__astroPHP_M, $t427)[1];
do {
do {
do {
$t428 = $l5 + 112; if ($t428 < 0 || $t428 + 4 > $__astroPHP_N) __oob($t428);
$l7 = unpack('V', $__astroPHP_M, $t428)[1];
$t429 = $l5 + 100; if ($t429 < 0 || $t429 + 4 > $__astroPHP_N) __oob($t429);
$t430 = ($l7 >= (unpack('V', $__astroPHP_M, $t429)[1]));
if ($t430) { break 1; }
$t431 = $l5 + 96; if ($t431 < 0 || $t431 + 4 > $__astroPHP_N) __oob($t431);
$t432 = (((unpack('V', $__astroPHP_M, $t431)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t432 < 0 || $t432 + 4 > $__astroPHP_N) __oob($t432);
$t433 = ((unpack('V', $__astroPHP_M, $t432)[1]) !== 92);
if ($t433) { break 1; }
$t434 = $l5 + 112; $t435 = ($l7 + 1) & 0xFFFFFFFF; if ($t434 < 0 || $t434 + 4 > $__astroPHP_N) __oob($t434);
$__astroPHP_M[$t434] = chr($t435 & 255); $__astroPHP_M[$t434 + 1] = chr(($t435 >> 8) & 255); $__astroPHP_M[$t434 + 2] = chr(($t435 >> 16) & 255); $__astroPHP_M[$t434 + 3] = chr(($t435 >> 24) & 255);
$t436 = $l5 + 116; $t437 = ($l8 + 1) & 0xFFFFFFFF; if ($t436 < 0 || $t436 + 4 > $__astroPHP_N) __oob($t436);
$__astroPHP_M[$t436] = chr($t437 & 255); $__astroPHP_M[$t436 + 1] = chr(($t437 >> 8) & 255); $__astroPHP_M[$t436 + 2] = chr(($t437 >> 16) & 255); $__astroPHP_M[$t436 + 3] = chr(($t437 >> 24) & 255);
C1720::f1720(($l5 + 48) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF);
$t438 = $l5 + 48; if ($t438 < 0 || $t438 + 4 > $__astroPHP_N) __oob($t438);
$t439 = (unpack('V', $__astroPHP_M, $t438)[1]) & 1;
if ($t439) { break 2; }
} while (false);
$t440 = $l5 + 116; $t441 = $l8; if ($t440 < 0 || $t440 + 4 > $__astroPHP_N) __oob($t440);
$__astroPHP_M[$t440] = chr($t441 & 255); $__astroPHP_M[$t440 + 1] = chr(($t441 >> 8) & 255); $__astroPHP_M[$t440 + 2] = chr(($t441 >> 16) & 255); $__astroPHP_M[$t440 + 3] = chr(($t441 >> 24) & 255);
$t442 = $l5 + 112; $t443 = $l7; if ($t442 < 0 || $t442 + 4 > $__astroPHP_N) __oob($t442);
$__astroPHP_M[$t442] = chr($t443 & 255); $__astroPHP_M[$t442 + 1] = chr(($t443 >> 8) & 255); $__astroPHP_M[$t442 + 2] = chr(($t443 >> 16) & 255); $__astroPHP_M[$t442 + 3] = chr(($t443 >> 24) & 255);
C1720::f1720(($l5 + 40) & 0xFFFFFFFF, ($l5 + 92) & 0xFFFFFFFF);
$t444 = $l5 + 40; if ($t444 < 0 || $t444 + 4 > $__astroPHP_N) __oob($t444);
$t445 = (((unpack('V', $__astroPHP_M, $t444)[1]) & 1) === 0);
if ($t445) { break 2; }
$l8 = 0;
$t446 = $l5 + 44; if ($t446 < 0 || $t446 + 4 > $__astroPHP_N) __oob($t446);
$t447 = $l5 + 116; if ($t447 < 0 || $t447 + 4 > $__astroPHP_N) __oob($t447);
$l22 = (((unpack('V', $__astroPHP_M, $t446)[1])) << (32 & 63)) | (unpack('V', $__astroPHP_M, $t447)[1]);
break 3;
} while (false);
$l8 = 0;
$t448 = $l5 + 52; if ($t448 < 0 || $t448 + 4 > $__astroPHP_N) __oob($t448);
$t449 = $l5 + 116; if ($t449 < 0 || $t449 + 4 > $__astroPHP_N) __oob($t449);
$l22 = (((unpack('V', $__astroPHP_M, $t448)[1])) << (32 & 63)) | (unpack('V', $__astroPHP_M, $t449)[1]);
break 2;
} while (false);
$l10 = 4294967295;
do {
$t450 = $l5 + 112; if ($t450 < 0 || $t450 + 4 > $__astroPHP_N) __oob($t450);
$l3 = unpack('V', $__astroPHP_M, $t450)[1];
$t451 = $l5 + 100; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$l11 = (int)(($l3 >= (unpack('V', $__astroPHP_M, $t451)[1])));
$t452 = $l11;
if ($t452) { break 1; }
$t453 = $l5 + 96; if ($t453 < 0 || $t453 + 4 > $__astroPHP_N) __oob($t453);
$t454 = (((unpack('V', $__astroPHP_M, $t453)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t454 < 0 || $t454 + 4 > $__astroPHP_N) __oob($t454);
$l10 = unpack('V', $__astroPHP_M, $t454)[1];
} while (false);
$l8 = 255;
$l22 = $l24;
$l7 = $l6;
do {
do {
do {
do {
$l10 = $l10;
$t455 = ($l10 + 1) & 0xFFFFFFFF;
if ($t455 === 0) { break 6; } elseif ($t455 === 1) { break 4; } elseif ($t455 === 2) { break 4; } elseif ($t455 === 3) { break 4; } elseif ($t455 === 4) { break 4; } elseif ($t455 === 5) { break 4; } elseif ($t455 === 6) { break 4; } elseif ($t455 === 7) { break 4; } elseif ($t455 === 8) { break 4; } elseif ($t455 === 9) { break 4; } elseif ($t455 === 10) { break 4; } elseif ($t455 === 11) { break 6; } elseif ($t455 === 12) { break 4; } elseif ($t455 === 13) { break 4; } elseif ($t455 === 14) { break 6; } elseif ($t455 === 15) { break 4; } elseif ($t455 === 16) { break 4; } elseif ($t455 === 17) { break 4; } elseif ($t455 === 18) { break 4; } elseif ($t455 === 19) { break 4; } elseif ($t455 === 20) { break 4; } elseif ($t455 === 21) { break 4; } elseif ($t455 === 22) { break 4; } elseif ($t455 === 23) { break 4; } elseif ($t455 === 24) { break 4; } elseif ($t455 === 25) { break 4; } elseif ($t455 === 26) { break 4; } elseif ($t455 === 27) { break 4; } elseif ($t455 === 28) { break 4; } elseif ($t455 === 29) { break 4; } elseif ($t455 === 30) { break 4; } elseif ($t455 === 31) { break 4; } elseif ($t455 === 32) { break 4; } elseif ($t455 === 33) { break 4; } elseif ($t455 === 34) { break 4; } elseif ($t455 === 35) { break 4; } elseif ($t455 === 36) { break 4; } elseif ($t455 === 37) { break 2; } else { break 1; }
} while (false);
$l8 = 255;
$l22 = $l24;
$l7 = $l6;
$t456 = ($l10 + 4294967204) & 0xFFFFFFFF;
if ($t456 === 0) { break 5; } elseif ($t456 === 1) { break 3; } elseif ($t456 === 2) { break 3; } elseif ($t456 === 3) { break 3; } elseif ($t456 === 4) { break 5; } else { break 2; }
} while (false);
$l8 = 254;
$l22 = $l24;
$t457 = $l5 + 104; if ($t457 < 0 || $t457 + 4 > $__astroPHP_N) __oob($t457);
$l7 = unpack('V', $__astroPHP_M, $t457)[1];
$t458 = $l5 + 116; if ($t458 < 0 || $t458 + 4 > $__astroPHP_N) __oob($t458);
$t459 = C1721::f1721(($l7 + $l9) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t458)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t459;
break 4;
} while (false);
$l8 = 255;
$l22 = $l24;
$l7 = $l6;
$t460 = ((($l10 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t460) { break 3; }
} while (false);
do {
$t461 = $l11;
if ($t461) { break 1; }
do {
do {
$t462 = $l5 + 96; if ($t462 < 0 || $t462 + 4 > $__astroPHP_N) __oob($t462);
$t463 = (((unpack('V', $__astroPHP_M, $t462)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t463 < 0 || $t463 + 4 > $__astroPHP_N) __oob($t463);
$l7 = unpack('V', $__astroPHP_M, $t463)[1];
$t464 = ($l7 >= 128);
if ($t464) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t465 = ($l7 >= 2048);
if ($t465) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t466 = $l5 + 112; $t467 = ($l3 + 1) & 0xFFFFFFFF; if ($t466 < 0 || $t466 + 4 > $__astroPHP_N) __oob($t466);
$__astroPHP_M[$t466] = chr($t467 & 255); $__astroPHP_M[$t466 + 1] = chr(($t467 >> 8) & 255); $__astroPHP_M[$t466 + 2] = chr(($t467 >> 16) & 255); $__astroPHP_M[$t466 + 3] = chr(($t467 >> 24) & 255);
$t468 = $l5 + 116; if ($t468 < 0 || $t468 + 4 > $__astroPHP_N) __oob($t468);
$t469 = $l5 + 116; $t470 = ((unpack('V', $__astroPHP_M, $t468)[1]) + $l7) & 0xFFFFFFFF; if ($t469 < 0 || $t469 + 4 > $__astroPHP_N) __oob($t469);
$__astroPHP_M[$t469] = chr($t470 & 255); $__astroPHP_M[$t469 + 1] = chr(($t470 >> 8) & 255); $__astroPHP_M[$t469 + 2] = chr(($t470 >> 16) & 255); $__astroPHP_M[$t469 + 3] = chr(($t470 >> 24) & 255);
} while (false);
$l8 = 0;
$t471 = $l5 + 116; if ($t471 < 0 || $t471 + 4 > $__astroPHP_N) __oob($t471);
$l22 = ($l10 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t471)[1]);
} while (false);
$l7 = $l9;
} while (false);
$l7 = $l7;
$l22 = $l22;
do {
do {
do {
do {
do {
$l8 = $l8;
$t472 = ($l8 + 4294967042) & 0xFFFFFFFF;
if ($t472 === 0) { break 1; } elseif ($t472 === 1) { break 3; } else { break 2; }
} while (false);
C112::f112(($l5 + 132) & 0xFFFFFFFF, 4, 16);
$l7 = $l7;
$l9 = 4294967295;
break 3;
} while (false);
$t473 = $l5 + 104; if ($t473 < 0 || $t473 + 4 > $__astroPHP_N) __oob($t473);
$l6 = unpack('V', $__astroPHP_M, $t473)[1];
$l9 = ($l6 + $l7) & 0xFFFFFFFF;
$l24 = (($l8 === 254)) ? $l23 : $l22;
$l6 = ($l6 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = ((__shru64($l24, 32)) & 0xFFFFFFFF);
do {
do {
$t474 = __ltu64($l24, 281474976710656);
if ($t474) { break 1; }
$t475 = $l5 + 108; if ($t475 < 0 || $t475 + 1 > $__astroPHP_N) __oob($t475);
$t476 = (((ord($__astroPHP_M[$t475])) & 1) === 0);
if ($t476) { break 2; }
} while (false);
do {
$t477 = $l5 + 140; if ($t477 < 0 || $t477 + 4 > $__astroPHP_N) __oob($t477);
$l11 = unpack('V', $__astroPHP_M, $t477)[1];
$t478 = $l5 + 132; if ($t478 < 0 || $t478 + 4 > $__astroPHP_N) __oob($t478);
$t479 = ($l11 !== (unpack('V', $__astroPHP_M, $t478)[1]));
if ($t479) { break 1; }
C864::f864(($l5 + 132) & 0xFFFFFFFF);
} while (false);
$t480 = $l5 + 136; if ($t480 < 0 || $t480 + 4 > $__astroPHP_N) __oob($t480);
$l3 = ((unpack('V', $__astroPHP_M, $t480)[1]) + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t481 = $l3 + 12; $t482 = $l8; if ($t481 < 0 || $t481 + 1 > $__astroPHP_N) __oob($t481);
$__astroPHP_M[$t481] = chr($t482 & 255);
$t483 = $l3 + 8; $t484 = $l10; if ($t483 < 0 || $t483 + 4 > $__astroPHP_N) __oob($t483);
$__astroPHP_M[$t483] = chr($t484 & 255); $__astroPHP_M[$t483 + 1] = chr(($t484 >> 8) & 255); $__astroPHP_M[$t483 + 2] = chr(($t484 >> 16) & 255); $__astroPHP_M[$t483 + 3] = chr(($t484 >> 24) & 255);
$t485 = $l3 + 4; $t486 = $l6; if ($t485 < 0 || $t485 + 4 > $__astroPHP_N) __oob($t485);
$__astroPHP_M[$t485] = chr($t486 & 255); $__astroPHP_M[$t485 + 1] = chr(($t486 >> 8) & 255); $__astroPHP_M[$t485 + 2] = chr(($t486 >> 16) & 255); $__astroPHP_M[$t485 + 3] = chr(($t486 >> 24) & 255);
$t487 = $l3; $t488 = $l9; if ($t487 < 0 || $t487 + 4 > $__astroPHP_N) __oob($t487);
$__astroPHP_M[$t487] = chr($t488 & 255); $__astroPHP_M[$t487 + 1] = chr(($t488 >> 8) & 255); $__astroPHP_M[$t487 + 2] = chr(($t488 >> 16) & 255); $__astroPHP_M[$t487 + 3] = chr(($t488 >> 24) & 255);
$l8 = ($l11 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l3 = $l10 & 1023;
$l11 = (((($l10 + 4294901760) & 0xFFFFFFFF) >> (10 & 31)) + 55296) & 0xFFFFFFFF;
do {
$t489 = $l5 + 140; if ($t489 < 0 || $t489 + 4 > $__astroPHP_N) __oob($t489);
$l10 = unpack('V', $__astroPHP_M, $t489)[1];
$t490 = $l5 + 132; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$t491 = ($l10 !== (unpack('V', $__astroPHP_M, $t490)[1]));
if ($t491) { break 1; }
C864::f864(($l5 + 132) & 0xFFFFFFFF);
} while (false);
$l12 = $l3 | 56320;
$t492 = $l5 + 136; if ($t492 < 0 || $t492 + 4 > $__astroPHP_N) __oob($t492);
$l3 = ((unpack('V', $__astroPHP_M, $t492)[1]) + (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t493 = $l3 + 12; $t494 = $l8; if ($t493 < 0 || $t493 + 1 > $__astroPHP_N) __oob($t493);
$__astroPHP_M[$t493] = chr($t494 & 255);
$t495 = $l3 + 8; $t496 = $l11; if ($t495 < 0 || $t495 + 4 > $__astroPHP_N) __oob($t495);
$__astroPHP_M[$t495] = chr($t496 & 255); $__astroPHP_M[$t495 + 1] = chr(($t496 >> 8) & 255); $__astroPHP_M[$t495 + 2] = chr(($t496 >> 16) & 255); $__astroPHP_M[$t495 + 3] = chr(($t496 >> 24) & 255);
$t497 = $l3 + 4; $t498 = $l6; if ($t497 < 0 || $t497 + 4 > $__astroPHP_N) __oob($t497);
$__astroPHP_M[$t497] = chr($t498 & 255); $__astroPHP_M[$t497 + 1] = chr(($t498 >> 8) & 255); $__astroPHP_M[$t497 + 2] = chr(($t498 >> 16) & 255); $__astroPHP_M[$t497 + 3] = chr(($t498 >> 24) & 255);
$t499 = $l3; $t500 = $l9; if ($t499 < 0 || $t499 + 4 > $__astroPHP_N) __oob($t499);
$__astroPHP_M[$t499] = chr($t500 & 255); $__astroPHP_M[$t499 + 1] = chr(($t500 >> 8) & 255); $__astroPHP_M[$t499 + 2] = chr(($t500 >> 16) & 255); $__astroPHP_M[$t499 + 3] = chr(($t500 >> 24) & 255);
$l3 = ($l10 + 1) & 0xFFFFFFFF;
$t501 = $l5 + 140; $t502 = $l3; if ($t501 < 0 || $t501 + 4 > $__astroPHP_N) __oob($t501);
$__astroPHP_M[$t501] = chr($t502 & 255); $__astroPHP_M[$t501 + 1] = chr(($t502 >> 8) & 255); $__astroPHP_M[$t501 + 2] = chr(($t502 >> 16) & 255); $__astroPHP_M[$t501 + 3] = chr(($t502 >> 24) & 255);
do {
$t503 = $l5 + 132; if ($t503 < 0 || $t503 + 4 > $__astroPHP_N) __oob($t503);
$t504 = ($l3 !== (unpack('V', $__astroPHP_M, $t503)[1]));
if ($t504) { break 1; }
C864::f864(($l5 + 132) & 0xFFFFFFFF);
} while (false);
$t505 = $l5 + 136; if ($t505 < 0 || $t505 + 4 > $__astroPHP_N) __oob($t505);
$l3 = ((unpack('V', $__astroPHP_M, $t505)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t506 = $l3 + 12; $t507 = $l8; if ($t506 < 0 || $t506 + 1 > $__astroPHP_N) __oob($t506);
$__astroPHP_M[$t506] = chr($t507 & 255);
$t508 = $l3 + 8; $t509 = $l12; if ($t508 < 0 || $t508 + 4 > $__astroPHP_N) __oob($t508);
$__astroPHP_M[$t508] = chr($t509 & 255); $__astroPHP_M[$t508 + 1] = chr(($t509 >> 8) & 255); $__astroPHP_M[$t508 + 2] = chr(($t509 >> 16) & 255); $__astroPHP_M[$t508 + 3] = chr(($t509 >> 24) & 255);
$t510 = $l3 + 4; $t511 = $l6; if ($t510 < 0 || $t510 + 4 > $__astroPHP_N) __oob($t510);
$__astroPHP_M[$t510] = chr($t511 & 255); $__astroPHP_M[$t510 + 1] = chr(($t511 >> 8) & 255); $__astroPHP_M[$t510 + 2] = chr(($t511 >> 16) & 255); $__astroPHP_M[$t510 + 3] = chr(($t511 >> 24) & 255);
$t512 = $l3; $t513 = $l9; if ($t512 < 0 || $t512 + 4 > $__astroPHP_N) __oob($t512);
$__astroPHP_M[$t512] = chr($t513 & 255); $__astroPHP_M[$t512 + 1] = chr(($t513 >> 8) & 255); $__astroPHP_M[$t512 + 2] = chr(($t513 >> 16) & 255); $__astroPHP_M[$t512 + 3] = chr(($t513 >> 24) & 255);
$l8 = ($l10 + 2) & 0xFFFFFFFF;
break 3;
} while (false);
$t514 = $l5 + 140; if ($t514 < 0 || $t514 + 4 > $__astroPHP_N) __oob($t514);
$l8 = unpack('V', $__astroPHP_M, $t514)[1];
$t515 = $l5 + 136; if ($t515 < 0 || $t515 + 4 > $__astroPHP_N) __oob($t515);
$l7 = unpack('V', $__astroPHP_M, $t515)[1];
$t516 = $l5 + 132; if ($t516 < 0 || $t516 + 4 > $__astroPHP_N) __oob($t516);
$l9 = unpack('V', $__astroPHP_M, $t516)[1];
} while (false);
$l7 = $l7;
$l8 = $l8;
do {
do {
do {
do {
$l9 = $l9;
$t517 = ($l9 !== 4294967295);
if ($t517) { break 1; }
$l9 = $l7;
break 2;
} while (false);
$t518 = $l5 + 156; $t519 = $l8; if ($t518 < 0 || $t518 + 4 > $__astroPHP_N) __oob($t518);
$__astroPHP_M[$t518] = chr($t519 & 255); $__astroPHP_M[$t518 + 1] = chr(($t519 >> 8) & 255); $__astroPHP_M[$t518 + 2] = chr(($t519 >> 16) & 255); $__astroPHP_M[$t518 + 3] = chr(($t519 >> 24) & 255);
$t520 = $l5 + 152; $t521 = $l7; if ($t520 < 0 || $t520 + 4 > $__astroPHP_N) __oob($t520);
$__astroPHP_M[$t520] = chr($t521 & 255); $__astroPHP_M[$t520 + 1] = chr(($t521 >> 8) & 255); $__astroPHP_M[$t520 + 2] = chr(($t521 >> 16) & 255); $__astroPHP_M[$t520 + 3] = chr(($t521 >> 24) & 255);
$t522 = $l5 + 148; $t523 = $l9; if ($t522 < 0 || $t522 + 4 > $__astroPHP_N) __oob($t522);
$__astroPHP_M[$t522] = chr($t523 & 255); $__astroPHP_M[$t522 + 1] = chr(($t523 >> 8) & 255); $__astroPHP_M[$t522 + 2] = chr(($t523 >> 16) & 255); $__astroPHP_M[$t522 + 3] = chr(($t523 >> 24) & 255);
$t524 = $l5 + 112; if ($t524 < 0 || $t524 + 4 > $__astroPHP_N) __oob($t524);
$l7 = unpack('V', $__astroPHP_M, $t524)[1];
$t525 = $l5 + 100; if ($t525 < 0 || $t525 + 4 > $__astroPHP_N) __oob($t525);
$l8 = unpack('V', $__astroPHP_M, $t525)[1];
$t526 = ($l7 >= $l8);
if ($t526) { break 3; }
$t527 = $l5 + 96; if ($t527 < 0 || $t527 + 4 > $__astroPHP_N) __oob($t527);
$t528 = (((unpack('V', $__astroPHP_M, $t527)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t528 < 0 || $t528 + 4 > $__astroPHP_N) __oob($t528);
$t529 = ((unpack('V', $__astroPHP_M, $t528)[1]) !== 96);
if ($t529) { break 3; }
$t530 = $l5 + 116; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$l9 = ((unpack('V', $__astroPHP_M, $t530)[1]) + 1) & 0xFFFFFFFF;
$t531 = $l5 + 116; $t532 = $l9; if ($t531 < 0 || $t531 + 4 > $__astroPHP_N) __oob($t531);
$__astroPHP_M[$t531] = chr($t532 & 255); $__astroPHP_M[$t531 + 1] = chr(($t532 >> 8) & 255); $__astroPHP_M[$t531 + 2] = chr(($t532 >> 16) & 255); $__astroPHP_M[$t531 + 3] = chr(($t532 >> 24) & 255);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t533 = $l5 + 112; $t534 = $l7; if ($t533 < 0 || $t533 + 4 > $__astroPHP_N) __oob($t533);
$__astroPHP_M[$t533] = chr($t534 & 255); $__astroPHP_M[$t533 + 1] = chr(($t534 >> 8) & 255); $__astroPHP_M[$t533 + 2] = chr(($t534 >> 16) & 255); $__astroPHP_M[$t533 + 3] = chr(($t534 >> 24) & 255);
$t535 = $l5 + 104; if ($t535 < 0 || $t535 + 4 > $__astroPHP_N) __oob($t535);
$l6 = unpack('V', $__astroPHP_M, $t535)[1];
do {
$t536 = ($l7 < $l8);
if ($t536) { break 1; }
C1745::f1745(($l5 + 24) & 0xFFFFFFFF, $l6, $l9);
$t537 = $l5 + 156; if ($t537 < 0 || $t537 + 4 > $__astroPHP_N) __oob($t537);
$l8 = unpack('V', $__astroPHP_M, $t537)[1];
$t538 = $l5 + 152; if ($t538 < 0 || $t538 + 4 > $__astroPHP_N) __oob($t538);
$l9 = unpack('V', $__astroPHP_M, $t538)[1];
$t539 = $l5 + 148; if ($t539 < 0 || $t539 + 4 > $__astroPHP_N) __oob($t539);
$l6 = unpack('V', $__astroPHP_M, $t539)[1];
break 3;
} while (false);
C1743::f1743(($l5 + 16) & 0xFFFFFFFF, ($l6 + $l9) & 0xFFFFFFFF);
$t540 = $l5 + 16; if ($t540 < 0 || $t540 + 4 > $__astroPHP_N) __oob($t540);
$t541 = $l5 + 20; if ($t541 < 0 || $t541 + 4 > $__astroPHP_N) __oob($t541);
$t542 = C1722::f1722(unpack('V', $__astroPHP_M, $t540)[1], unpack('V', $__astroPHP_M, $t541)[1]);
$l7 = $t542;
C112::f112(($l5 + 148) & 0xFFFFFFFF, 4, 16);
$l9 = $l7;
} while (false);
$l6 = 4294967295;
} while (false);
$l7 = $l8;
$l8 = $l9;
$l9 = $l6;
break 5;
} while (false);
$t543 = $l5 + 116; if ($t543 < 0 || $t543 + 4 > $__astroPHP_N) __oob($t543);
$t544 = $l5 + 104; if ($t544 < 0 || $t544 + 4 > $__astroPHP_N) __oob($t544);
C1743::f1743(($l5 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t543)[1]) + (unpack('V', $__astroPHP_M, $t544)[1])) & 0xFFFFFFFF);
$t545 = $l5 + 32; if ($t545 < 0 || $t545 + 4 > $__astroPHP_N) __oob($t545);
$t546 = $l5 + 36; if ($t546 < 0 || $t546 + 4 > $__astroPHP_N) __oob($t546);
$t547 = C1722::f1722(unpack('V', $__astroPHP_M, $t545)[1], unpack('V', $__astroPHP_M, $t546)[1]);
$l8 = $t547;
C112::f112(($l5 + 148) & 0xFFFFFFFF, 4, 16);
$l8 = $l8;
$l9 = 4294967295;
break 4;
} while (false);
$l22 = $l22;
$l7 = $l7;
$l24 = $l24;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t548 = $l5 + 104; if ($t548 < 0 || $t548 + 4 > $__astroPHP_N) __oob($t548);
C1743::f1743(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t548)[1]);
$t549 = $l5 + 8; if ($t549 < 0 || $t549 + 4 > $__astroPHP_N) __oob($t549);
$t550 = $l5 + 12; if ($t550 < 0 || $t550 + 4 > $__astroPHP_N) __oob($t550);
$t551 = C1722::f1722(unpack('V', $__astroPHP_M, $t549)[1], unpack('V', $__astroPHP_M, $t550)[1]);
$l8 = $t551;
$l9 = 4294967295;
} while (false);
$l8 = $l8;
$l6 = $l7;
C132::f132(($l5 + 92) & 0xFFFFFFFF);
C950::f950(($l5 + 92) & 0xFFFFFFFF);
do {
$l7 = $l9;
$t552 = ($l7 === 4294967295);
if ($t552) { break 1; }
$l7 = $l7;
$l8 = $l8;
$l9 = $l6;
break 4;
} while (false);
$t553 = $l0; $t554 = 4294967295; if ($t553 < 0 || $t553 + 4 > $__astroPHP_N) __oob($t553);
$__astroPHP_M[$t553] = chr($t554 & 255); $__astroPHP_M[$t553 + 1] = chr(($t554 >> 8) & 255); $__astroPHP_M[$t553 + 2] = chr(($t554 >> 16) & 255); $__astroPHP_M[$t553 + 3] = chr(($t554 >> 24) & 255);
$t555 = $l0 + 4; $t556 = $l8; if ($t555 < 0 || $t555 + 4 > $__astroPHP_N) __oob($t555);
$__astroPHP_M[$t555] = chr($t556 & 255); $__astroPHP_M[$t555 + 1] = chr(($t556 >> 8) & 255); $__astroPHP_M[$t555 + 2] = chr(($t556 >> 16) & 255); $__astroPHP_M[$t555 + 3] = chr(($t556 >> 24) & 255);
break 4;
} while (false);
C1753::f1753(($l5 + 92) & 0xFFFFFFFF, $l1, $l8);
$t557 = $l5 + 104; $t558 = $l22; if ($t557 < 0 || $t557 + 8 > $__astroPHP_N) __oob($t557);
__st64($__astroPHP_M, $t557, $t558);
$t559 = $l5 + 112; $t560 = 0; if ($t559 < 0 || $t559 + 8 > $__astroPHP_N) __oob($t559);
__st64($__astroPHP_M, $t559, $t560);
do {
do {
do {
$t561 = $l5 + 100; if ($t561 < 0 || $t561 + 4 > $__astroPHP_N) __oob($t561);
$t562 = ((unpack('V', $__astroPHP_M, $t561)[1]) === 0);
if ($t562) { break 1; }
$l7 = 34;
$t563 = $l5 + 96; if ($t563 < 0 || $t563 + 4 > $__astroPHP_N) __oob($t563);
$t564 = (unpack('V', $__astroPHP_M, $t563)[1]); if ($t564 < 0 || $t564 + 4 > $__astroPHP_N) __oob($t564);
$t565 = ((unpack('V', $__astroPHP_M, $t564)[1]) === 34);
if ($t565) { break 2; }
$l7 = 39;
$t566 = $l5 + 96; if ($t566 < 0 || $t566 + 4 > $__astroPHP_N) __oob($t566);
$t567 = (unpack('V', $__astroPHP_M, $t566)[1]); if ($t567 < 0 || $t567 + 4 > $__astroPHP_N) __oob($t567);
$t568 = ((unpack('V', $__astroPHP_M, $t567)[1]) === 39);
if ($t568) { break 2; }
} while (false);
$t569 = $l5 + 104; if ($t569 < 0 || $t569 + 4 > $__astroPHP_N) __oob($t569);
C1743::f1743(($l5 + 56) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t569)[1]);
$t570 = $l5 + 56; if ($t570 < 0 || $t570 + 4 > $__astroPHP_N) __oob($t570);
$t571 = $l5 + 60; if ($t571 < 0 || $t571 + 4 > $__astroPHP_N) __oob($t571);
$t572 = C1723::f1723(unpack('V', $__astroPHP_M, $t570)[1], unpack('V', $__astroPHP_M, $t571)[1]);
$l8 = $t572;
$l9 = 4294967295;
break 2;
} while (false);
$l3 = $l7;
$t573 = $l5 + 112; $t574 = 4294967297; if ($t573 < 0 || $t573 + 8 > $__astroPHP_N) __oob($t573);
__st64($__astroPHP_M, $t573, $t574);
$t575 = $l5 + 156; $t576 = 0; if ($t575 < 0 || $t575 + 4 > $__astroPHP_N) __oob($t575);
$__astroPHP_M[$t575] = chr($t576 & 255); $__astroPHP_M[$t575 + 1] = chr(($t576 >> 8) & 255); $__astroPHP_M[$t575 + 2] = chr(($t576 >> 16) & 255); $__astroPHP_M[$t575 + 3] = chr(($t576 >> 24) & 255);
$t577 = $l5 + 148; $t578 = 17179869184; if ($t577 < 0 || $t577 + 8 > $__astroPHP_N) __oob($t577);
__st64($__astroPHP_M, $t577, $t578);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l24 = $l24;
$l11 = $l7;
$l23 = $l22;
$t579 = $l5 + 116; if ($t579 < 0 || $t579 + 4 > $__astroPHP_N) __oob($t579);
$l6 = unpack('V', $__astroPHP_M, $t579)[1];
$l7 = 4294967295;
do {
$t580 = $l5 + 112; if ($t580 < 0 || $t580 + 4 > $__astroPHP_N) __oob($t580);
$l8 = unpack('V', $__astroPHP_M, $t580)[1];
$t581 = $l5 + 100; if ($t581 < 0 || $t581 + 4 > $__astroPHP_N) __oob($t581);
$l12 = unpack('V', $__astroPHP_M, $t581)[1];
$l10 = (int)(($l8 >= $l12));
$t582 = $l10;
if ($t582) { break 1; }
$t583 = $l5 + 96; if ($t583 < 0 || $t583 + 4 > $__astroPHP_N) __oob($t583);
$t584 = (((unpack('V', $__astroPHP_M, $t583)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t584 < 0 || $t584 + 4 > $__astroPHP_N) __oob($t584);
$l7 = unpack('V', $__astroPHP_M, $t584)[1];
} while (false);
do {
do {
$l7 = $l7;
$t585 = ($l7 === 4294967295);
if ($t585) { break 1; }
$t586 = ($l7 === 92);
if ($t586) { break 1; }
$t587 = ($l7 === $l3);
if ($t587) { break 1; }
$l9 = $l7;
do {
$t588 = ($l7 + 4294967286) & 0xFFFFFFFF;
if ($t588 === 0) { break 2; } elseif ($t588 === 1) { break 3; } elseif ($t588 === 2) { break 3; } elseif ($t588 === 3) { break 2; } else { break 1; }
} while (false);
$l9 = $l7;
$t589 = ((($l7 + 4294959064) & 0xFFFFFFFF) >= 2);
if ($t589) { break 2; }
} while (false);
$l9 = 4294967295;
} while (false);
do {
do {
do {
do {
$l7 = $l9;
$t590 = ($l7 === 4294967295);
if ($t590) { break 1; }
do {
$t591 = $l10;
if ($t591) { break 1; }
do {
do {
$t592 = $l5 + 96; if ($t592 < 0 || $t592 + 4 > $__astroPHP_N) __oob($t592);
$t593 = (((unpack('V', $__astroPHP_M, $t592)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t593 < 0 || $t593 + 4 > $__astroPHP_N) __oob($t593);
$l9 = unpack('V', $__astroPHP_M, $t593)[1];
$t594 = ($l9 >= 128);
if ($t594) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t595 = ($l9 >= 2048);
if ($t595) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l9 < 65536)) ? 3 : 4;
} while (false);
$t596 = $l5 + 112; $t597 = ($l8 + 1) & 0xFFFFFFFF; if ($t596 < 0 || $t596 + 4 > $__astroPHP_N) __oob($t596);
$__astroPHP_M[$t596] = chr($t597 & 255); $__astroPHP_M[$t596 + 1] = chr(($t597 >> 8) & 255); $__astroPHP_M[$t596 + 2] = chr(($t597 >> 16) & 255); $__astroPHP_M[$t596 + 3] = chr(($t597 >> 24) & 255);
$t598 = $l5 + 116; $t599 = ($l9 + $l6) & 0xFFFFFFFF; if ($t598 < 0 || $t598 + 4 > $__astroPHP_N) __oob($t598);
$__astroPHP_M[$t598] = chr($t599 & 255); $__astroPHP_M[$t598 + 1] = chr(($t599 >> 8) & 255); $__astroPHP_M[$t598 + 2] = chr(($t599 >> 16) & 255); $__astroPHP_M[$t598 + 3] = chr(($t599 >> 24) & 255);
} while (false);
$l9 = 0;
$t600 = $l5 + 116; if ($t600 < 0 || $t600 + 4 > $__astroPHP_N) __oob($t600);
$l22 = ($l7 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t600)[1]);
break 2;
} while (false);
do {
$t601 = $l10;
if ($t601) { break 1; }
do {
do {
do {
$t602 = $l5 + 96; if ($t602 < 0 || $t602 + 4 > $__astroPHP_N) __oob($t602);
$l9 = unpack('V', $__astroPHP_M, $t602)[1];
$t603 = (($l9 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t603 < 0 || $t603 + 4 > $__astroPHP_N) __oob($t603);
$l7 = unpack('V', $__astroPHP_M, $t603)[1];
$t604 = ($l7 + 4294959064) & 0xFFFFFFFF;
if ($t604 === 0) { break 1; } elseif ($t604 === 1) { break 2; } else { break 3; }
} while (false);
$t605 = $l5 + 112; $t606 = ($l8 + 1) & 0xFFFFFFFF; if ($t605 < 0 || $t605 + 4 > $__astroPHP_N) __oob($t605);
$__astroPHP_M[$t605] = chr($t606 & 255); $__astroPHP_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroPHP_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroPHP_M[$t605 + 3] = chr(($t606 >> 24) & 255);
$l7 = ($l6 + 3) & 0xFFFFFFFF;
$t607 = $l5 + 116; $t608 = $l7; if ($t607 < 0 || $t607 + 4 > $__astroPHP_N) __oob($t607);
$__astroPHP_M[$t607] = chr($t608 & 255); $__astroPHP_M[$t607 + 1] = chr(($t608 >> 8) & 255); $__astroPHP_M[$t607 + 2] = chr(($t608 >> 16) & 255); $__astroPHP_M[$t607 + 3] = chr(($t608 >> 24) & 255);
$l9 = 0;
$l22 = $l7 | 35356170780672;
break 4;
} while (false);
$t609 = $l5 + 112; $t610 = ($l8 + 1) & 0xFFFFFFFF; if ($t609 < 0 || $t609 + 4 > $__astroPHP_N) __oob($t609);
$__astroPHP_M[$t609] = chr($t610 & 255); $__astroPHP_M[$t609 + 1] = chr(($t610 >> 8) & 255); $__astroPHP_M[$t609 + 2] = chr(($t610 >> 16) & 255); $__astroPHP_M[$t609 + 3] = chr(($t610 >> 24) & 255);
$l7 = ($l6 + 3) & 0xFFFFFFFF;
$t611 = $l5 + 116; $t612 = $l7; if ($t611 < 0 || $t611 + 4 > $__astroPHP_N) __oob($t611);
$__astroPHP_M[$t611] = chr($t612 & 255); $__astroPHP_M[$t611 + 1] = chr(($t612 >> 8) & 255); $__astroPHP_M[$t611 + 2] = chr(($t612 >> 16) & 255); $__astroPHP_M[$t611 + 3] = chr(($t612 >> 24) & 255);
$l9 = 0;
$l22 = $l7 | 35360465747968;
break 3;
} while (false);
$t613 = ($l7 !== 92);
if ($t613) { break 1; }
$l7 = ($l8 + 1) & 0xFFFFFFFF;
$t614 = $l5 + 112; $t615 = $l7; if ($t614 < 0 || $t614 + 4 > $__astroPHP_N) __oob($t614);
$__astroPHP_M[$t614] = chr($t615 & 255); $__astroPHP_M[$t614 + 1] = chr(($t615 >> 8) & 255); $__astroPHP_M[$t614 + 2] = chr(($t615 >> 16) & 255); $__astroPHP_M[$t614 + 3] = chr(($t615 >> 24) & 255);
$l14 = ($l6 + 1) & 0xFFFFFFFF;
$t616 = $l5 + 116; $t617 = $l14; if ($t616 < 0 || $t616 + 4 > $__astroPHP_N) __oob($t616);
$__astroPHP_M[$t616] = chr($t617 & 255); $__astroPHP_M[$t616 + 1] = chr(($t617 >> 8) & 255); $__astroPHP_M[$t616 + 2] = chr(($t617 >> 16) & 255); $__astroPHP_M[$t616 + 3] = chr(($t617 >> 24) & 255);
$l13 = 4294967295;
do {
$t618 = ($l7 >= $l12);
if ($t618) { break 1; }
$t619 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t619 < 0 || $t619 + 4 > $__astroPHP_N) __oob($t619);
$l13 = unpack('V', $__astroPHP_M, $t619)[1];
} while (false);
$l10 = 4294967295;
do {
$l13 = $l13;
$t620 = ($l13 === 4294967295);
if ($t620) { break 1; }
$t621 = C1715::f1715($l13);
$l10 = ($t621) ? $l13 : 4294967295;
} while (false);
do {
do {
do {
$l10 = $l10;
$t622 = ($l10 === 4294967295);
if ($t622) { break 1; }
$t623 = ($l7 >= $l12);
if ($t623) { break 2; }
do {
do {
$t624 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t624 < 0 || $t624 + 4 > $__astroPHP_N) __oob($t624);
$l7 = unpack('V', $__astroPHP_M, $t624)[1];
$t625 = ($l7 >= 128);
if ($t625) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t626 = ($l7 >= 2048);
if ($t626) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t627 = $l5 + 112; $t628 = ($l8 + 2) & 0xFFFFFFFF; if ($t627 < 0 || $t627 + 4 > $__astroPHP_N) __oob($t627);
$__astroPHP_M[$t627] = chr($t628 & 255); $__astroPHP_M[$t627 + 1] = chr(($t628 >> 8) & 255); $__astroPHP_M[$t627 + 2] = chr(($t628 >> 16) & 255); $__astroPHP_M[$t627 + 3] = chr(($t628 >> 24) & 255);
$t629 = $l5 + 116; $t630 = ($l7 + $l14) & 0xFFFFFFFF; if ($t629 < 0 || $t629 + 4 > $__astroPHP_N) __oob($t629);
$__astroPHP_M[$t629] = chr($t630 & 255); $__astroPHP_M[$t629 + 1] = chr(($t630 >> 8) & 255); $__astroPHP_M[$t629 + 2] = chr(($t630 >> 16) & 255); $__astroPHP_M[$t629 + 3] = chr(($t630 >> 24) & 255);
break 2;
} while (false);
$l10 = 4294967295;
do {
$l15 = (int)(($l7 >= $l12));
$t631 = $l15;
if ($t631) { break 1; }
$t632 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t632 < 0 || $t632 + 4 > $__astroPHP_N) __oob($t632);
$l10 = unpack('V', $__astroPHP_M, $t632)[1];
} while (false);
do {
do {
$l10 = $l10;
$t633 = ($l10 !== 4294967295);
if ($t633) { break 1; }
$l13 = 4294967295;
break 2;
} while (false);
do {
$t634 = C1715::f1715($l10);
$t635 = ($t634 === 0);
if ($t635) { break 1; }
$l13 = 4294967295;
break 2;
} while (false);
do {
$t636 = ((($l10 + 4294967248) & 0xFFFFFFFF) >= 10);
if ($t636) { break 1; }
$l13 = 4294967295;
break 2;
} while (false);
$l13 = 4294967295;
do {
do {
$t637 = ($l10 + 4294967286) & 0xFFFFFFFF;
if ($t637 === 0) { break 3; } elseif ($t637 === 1) { break 2; } elseif ($t637 === 2) { break 2; } elseif ($t637 === 3) { break 3; } else { break 1; }
} while (false);
$l13 = 4294967295;
do {
$t638 = ($l10 + 4294967179) & 0xFFFFFFFF;
if ($t638 === 0) { break 3; } elseif ($t638 === 1) { break 2; } elseif ($t638 === 2) { break 2; } elseif ($t638 === 3) { break 3; } else { break 1; }
} while (false);
$l13 = 4294967295;
$t639 = ((($l10 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t639) { break 2; }
} while (false);
$l13 = $l10;
} while (false);
do {
do {
$l10 = $l13;
$t640 = ($l10 === 4294967295);
if ($t640) { break 1; }
$t641 = $l15;
if ($t641) { break 2; }
do {
do {
$t642 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t642 < 0 || $t642 + 4 > $__astroPHP_N) __oob($t642);
$l7 = unpack('V', $__astroPHP_M, $t642)[1];
$t643 = ($l7 >= 128);
if ($t643) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t644 = ($l7 >= 2048);
if ($t644) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t645 = $l5 + 112; $t646 = ($l8 + 2) & 0xFFFFFFFF; if ($t645 < 0 || $t645 + 4 > $__astroPHP_N) __oob($t645);
$__astroPHP_M[$t645] = chr($t646 & 255); $__astroPHP_M[$t645 + 1] = chr(($t646 >> 8) & 255); $__astroPHP_M[$t645 + 2] = chr(($t646 >> 16) & 255); $__astroPHP_M[$t645 + 3] = chr(($t646 >> 24) & 255);
$t647 = $l5 + 116; $t648 = ($l7 + $l14) & 0xFFFFFFFF; if ($t647 < 0 || $t647 + 4 > $__astroPHP_N) __oob($t647);
$__astroPHP_M[$t647] = chr($t648 & 255); $__astroPHP_M[$t647 + 1] = chr(($t648 >> 8) & 255); $__astroPHP_M[$t647 + 2] = chr(($t648 >> 16) & 255); $__astroPHP_M[$t647 + 3] = chr(($t648 >> 24) & 255);
break 2;
} while (false);
$l10 = 4294967295;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t649 = $l15;
if ($t649) { break 1; }
do {
$t650 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t650 < 0 || $t650 + 4 > $__astroPHP_N) __oob($t650);
$l10 = unpack('V', $__astroPHP_M, $t650)[1];
$t651 = ($l10 === 48);
if ($t651) { break 1; }
$l10 = $l10;
break 2;
} while (false);
$l13 = ($l8 + 2) & 0xFFFFFFFF;
$t652 = ($l13 >= $l12);
if ($t652) { break 2; }
$l10 = $l10;
$t653 = (($l9 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t653 < 0 || $t653 + 4 > $__astroPHP_N) __oob($t653);
$t654 = ((((unpack('V', $__astroPHP_M, $t653)[1]) + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t654) { break 2; }
} while (false);
do {
$l10 = $l10;
$l16 = (((($l10 + 4294967248) & 0xFFFFFFFF) < 10)) ? $l10 : 4294967295;
$l10 = (int)(($l16 > 55));
$t655 = $l10;
if ($t655) { break 1; }
do {
$t656 = $l15;
if ($t656) { break 1; }
do {
do {
$t657 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t657 < 0 || $t657 + 4 > $__astroPHP_N) __oob($t657);
$l7 = unpack('V', $__astroPHP_M, $t657)[1];
$t658 = ($l7 >= 128);
if ($t658) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t659 = ($l7 >= 2048);
if ($t659) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$t660 = $l5 + 112; $t661 = ($l8 + 2) & 0xFFFFFFFF; if ($t660 < 0 || $t660 + 4 > $__astroPHP_N) __oob($t660);
$__astroPHP_M[$t660] = chr($t661 & 255); $__astroPHP_M[$t660 + 1] = chr(($t661 >> 8) & 255); $__astroPHP_M[$t660 + 2] = chr(($t661 >> 16) & 255); $__astroPHP_M[$t660 + 3] = chr(($t661 >> 24) & 255);
$t662 = $l5 + 116; $t663 = ($l7 + $l14) & 0xFFFFFFFF; if ($t662 < 0 || $t662 + 4 > $__astroPHP_N) __oob($t662);
$__astroPHP_M[$t662] = chr($t663 & 255); $__astroPHP_M[$t662 + 1] = chr(($t663 >> 8) & 255); $__astroPHP_M[$t662 + 2] = chr(($t663 >> 16) & 255); $__astroPHP_M[$t662 + 3] = chr(($t663 >> 24) & 255);
} while (false);
$l13 = ($l16 + 4294967248) & 0xFFFFFFFF;
} while (false);
$l7 = $l13;
$t664 = $l10;
if ($t664) { break 4; }
do {
$t665 = $l7;
if ($t665) { break 1; }
$l10 = 4294967295;
do {
$t666 = $l5 + 112; if ($t666 < 0 || $t666 + 4 > $__astroPHP_N) __oob($t666);
$l13 = unpack('V', $__astroPHP_M, $t666)[1];
$t667 = ($l13 >= $l12);
if ($t667) { break 1; }
$t668 = (($l9 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t668 < 0 || $t668 + 4 > $__astroPHP_N) __oob($t668);
$l10 = unpack('V', $__astroPHP_M, $t668)[1];
} while (false);
$l13 = $l10;
$t669 = ($l13 === 4294967295);
if ($t669) { break 1; }
$l10 = 0;
$t670 = (($l13 & 2097150) !== 56);
if ($t670) { break 4; }
} while (false);
$l10 = 4294967295;
do {
$t671 = $l5 + 112; if ($t671 < 0 || $t671 + 4 > $__astroPHP_N) __oob($t671);
$l13 = unpack('V', $__astroPHP_M, $t671)[1];
$l14 = (int)(($l13 >= $l12));
$t672 = $l14;
if ($t672) { break 1; }
$t673 = (($l9 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t673 < 0 || $t673 + 4 > $__astroPHP_N) __oob($t673);
$l10 = unpack('V', $__astroPHP_M, $t673)[1];
} while (false);
do {
$l10 = $l10;
$l10 = (((($l10 + 4294967248) & 0xFFFFFFFF) < 10)) ? $l10 : 4294967295;
$t674 = ($l10 <= 55);
if ($t674) { break 1; }
$l10 = $l7;
break 4;
} while (false);
do {
$t675 = $l14;
if ($t675) { break 1; }
do {
do {
$t676 = (($l9 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t676 < 0 || $t676 + 4 > $__astroPHP_N) __oob($t676);
$l14 = unpack('V', $__astroPHP_M, $t676)[1];
$t677 = ($l14 >= 128);
if ($t677) { break 1; }
$l14 = 1;
break 2;
} while (false);
do {
$t678 = ($l14 >= 2048);
if ($t678) { break 1; }
$l14 = 2;
break 2;
} while (false);
$l14 = (($l14 < 65536)) ? 3 : 4;
} while (false);
$t679 = $l5 + 112; $t680 = ($l13 + 1) & 0xFFFFFFFF; if ($t679 < 0 || $t679 + 4 > $__astroPHP_N) __oob($t679);
$__astroPHP_M[$t679] = chr($t680 & 255); $__astroPHP_M[$t679 + 1] = chr(($t680 >> 8) & 255); $__astroPHP_M[$t679 + 2] = chr(($t680 >> 16) & 255); $__astroPHP_M[$t679 + 3] = chr(($t680 >> 24) & 255);
$t681 = $l5 + 116; if ($t681 < 0 || $t681 + 4 > $__astroPHP_N) __oob($t681);
$t682 = $l5 + 116; $t683 = ((unpack('V', $__astroPHP_M, $t681)[1]) + $l14) & 0xFFFFFFFF; if ($t682 < 0 || $t682 + 4 > $__astroPHP_N) __oob($t682);
$__astroPHP_M[$t682] = chr($t683 & 255); $__astroPHP_M[$t682 + 1] = chr(($t683 >> 8) & 255); $__astroPHP_M[$t682 + 2] = chr(($t683 >> 16) & 255); $__astroPHP_M[$t682 + 3] = chr(($t683 >> 24) & 255);
} while (false);
$l13 = 4294967295;
do {
$t684 = $l5 + 112; if ($t684 < 0 || $t684 + 4 > $__astroPHP_N) __oob($t684);
$l14 = unpack('V', $__astroPHP_M, $t684)[1];
$l15 = (int)(($l14 >= $l12));
$t685 = $l15;
if ($t685) { break 1; }
$t686 = (($l9 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t686 < 0 || $t686 + 4 > $__astroPHP_N) __oob($t686);
$l13 = unpack('V', $__astroPHP_M, $t686)[1];
} while (false);
do {
$l13 = $l13;
$l16 = (((($l13 + 4294967248) & 0xFFFFFFFF) < 10)) ? $l13 : 4294967295;
$l13 = (int)(($l16 > 55));
$t687 = $l13;
if ($t687) { break 1; }
do {
$t688 = $l15;
if ($t688) { break 1; }
do {
do {
$t689 = (($l9 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t689 < 0 || $t689 + 4 > $__astroPHP_N) __oob($t689);
$l9 = unpack('V', $__astroPHP_M, $t689)[1];
$t690 = ($l9 >= 128);
if ($t690) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t691 = ($l9 >= 2048);
if ($t691) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l9 < 65536)) ? 3 : 4;
} while (false);
$t692 = $l5 + 112; $t693 = ($l14 + 1) & 0xFFFFFFFF; if ($t692 < 0 || $t692 + 4 > $__astroPHP_N) __oob($t692);
$__astroPHP_M[$t692] = chr($t693 & 255); $__astroPHP_M[$t692 + 1] = chr(($t693 >> 8) & 255); $__astroPHP_M[$t692 + 2] = chr(($t693 >> 16) & 255); $__astroPHP_M[$t692 + 3] = chr(($t693 >> 24) & 255);
$t694 = $l5 + 116; if ($t694 < 0 || $t694 + 4 > $__astroPHP_N) __oob($t694);
$t695 = $l5 + 116; $t696 = ((unpack('V', $__astroPHP_M, $t694)[1]) + $l9) & 0xFFFFFFFF; if ($t695 < 0 || $t695 + 4 > $__astroPHP_N) __oob($t695);
$__astroPHP_M[$t695] = chr($t696 & 255); $__astroPHP_M[$t695 + 1] = chr(($t696 >> 8) & 255); $__astroPHP_M[$t695 + 2] = chr(($t696 >> 16) & 255); $__astroPHP_M[$t695 + 3] = chr(($t696 >> 24) & 255);
} while (false);
$l12 = ($l16 + 4294967248) & 0xFFFFFFFF;
} while (false);
$l12 = $l12;
$l9 = ($l10 + 4294967248) & 0xFFFFFFFF;
$t697 = $l13;
if ($t697) { break 2; }
$t698 = ($l7 > 3);
if ($t698) { break 2; }
$l10 = ((((($l9 << (3 & 31)) & 0xFFFFFFFF) + (($l7 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF;
break 3;
} while (false);
$t699 = $l5 + 112; $t700 = $l13; if ($t699 < 0 || $t699 + 4 > $__astroPHP_N) __oob($t699);
$__astroPHP_M[$t699] = chr($t700 & 255); $__astroPHP_M[$t699 + 1] = chr(($t700 >> 8) & 255); $__astroPHP_M[$t699 + 2] = chr(($t700 >> 16) & 255); $__astroPHP_M[$t699 + 3] = chr(($t700 >> 24) & 255);
$t701 = $l5 + 116; $t702 = ($l6 + 2) & 0xFFFFFFFF; if ($t701 < 0 || $t701 + 4 > $__astroPHP_N) __oob($t701);
$__astroPHP_M[$t701] = chr($t702 & 255); $__astroPHP_M[$t701 + 1] = chr(($t702 >> 8) & 255); $__astroPHP_M[$t701 + 2] = chr(($t702 >> 16) & 255); $__astroPHP_M[$t701 + 3] = chr(($t702 >> 24) & 255);
$l7 = 0;
$l9 = 0;
break 10;
} while (false);
$l10 = ($l9 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$l7 = $l10;
$t703 = $l5 + 109; if ($t703 < 0 || $t703 + 1 > $__astroPHP_N) __oob($t703);
$t704 = ord($__astroPHP_M[$t703]);
if ($t704) { break 2; }
$l7 = $l7;
$l9 = 0;
break 8;
} while (false);
do {
do {
do {
do {
do {
$t705 = $l5 + 112; if ($t705 < 0 || $t705 + 4 > $__astroPHP_N) __oob($t705);
$l7 = unpack('V', $__astroPHP_M, $t705)[1];
$t706 = ($l7 >= $l12);
if ($t706) { break 1; }
do {
$t707 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t707 < 0 || $t707 + 4 > $__astroPHP_N) __oob($t707);
$l10 = unpack('V', $__astroPHP_M, $t707)[1];
$t708 = (($l10 & 2097150) !== 56);
if ($t708) { break 1; }
$t709 = $l5 + 112; $t710 = ($l7 + 1) & 0xFFFFFFFF; if ($t709 < 0 || $t709 + 4 > $__astroPHP_N) __oob($t709);
$__astroPHP_M[$t709] = chr($t710 & 255); $__astroPHP_M[$t709 + 1] = chr(($t710 >> 8) & 255); $__astroPHP_M[$t709 + 2] = chr(($t710 >> 16) & 255); $__astroPHP_M[$t709 + 3] = chr(($t710 >> 24) & 255);
$t711 = $l5 + 116; if ($t711 < 0 || $t711 + 4 > $__astroPHP_N) __oob($t711);
$l7 = ((unpack('V', $__astroPHP_M, $t711)[1]) + 1) & 0xFFFFFFFF;
$t712 = $l5 + 116; $t713 = $l7; if ($t712 < 0 || $t712 + 4 > $__astroPHP_N) __oob($t712);
$__astroPHP_M[$t712] = chr($t713 & 255); $__astroPHP_M[$t712 + 1] = chr(($t713 >> 8) & 255); $__astroPHP_M[$t712 + 2] = chr(($t713 >> 16) & 255); $__astroPHP_M[$t712 + 3] = chr(($t713 >> 24) & 255);
$t714 = $l5 + 109; if ($t714 < 0 || $t714 + 1 > $__astroPHP_N) __oob($t714);
$t715 = ord($__astroPHP_M[$t714]);
if ($t715) { break 4; }
$l7 = $l10;
$l9 = 0;
break 13;
} while (false);
$t716 = ($l10 !== 120);
if ($t716) { break 1; }
$t717 = $l5 + 116; if ($t717 < 0 || $t717 + 4 > $__astroPHP_N) __oob($t717);
$l13 = unpack('V', $__astroPHP_M, $t717)[1];
$l14 = ($l7 + 1) & 0xFFFFFFFF;
$t718 = $l5 + 112; $t719 = $l14; if ($t718 < 0 || $t718 + 4 > $__astroPHP_N) __oob($t718);
$__astroPHP_M[$t718] = chr($t719 & 255); $__astroPHP_M[$t718 + 1] = chr(($t719 >> 8) & 255); $__astroPHP_M[$t718 + 2] = chr(($t719 >> 16) & 255); $__astroPHP_M[$t718 + 3] = chr(($t719 >> 24) & 255);
$l18 = ($l13 + 1) & 0xFFFFFFFF;
$t720 = $l5 + 116; $t721 = $l18; if ($t720 < 0 || $t720 + 4 > $__astroPHP_N) __oob($t720);
$__astroPHP_M[$t720] = chr($t721 & 255); $__astroPHP_M[$t720 + 1] = chr(($t721 >> 8) & 255); $__astroPHP_M[$t720 + 2] = chr(($t721 >> 16) & 255); $__astroPHP_M[$t720 + 3] = chr(($t721 >> 24) & 255);
$l10 = 4294967295;
do {
$l16 = (int)(($l14 >= $l12));
$t722 = $l16;
if ($t722) { break 1; }
$t723 = (($l9 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t723 < 0 || $t723 + 4 > $__astroPHP_N) __oob($t723);
$l10 = unpack('V', $__astroPHP_M, $t723)[1];
} while (false);
$l15 = 4294967295;
do {
$l10 = $l10;
$t724 = ($l10 === 4294967295);
if ($t724) { break 1; }
$l15 = ((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l10 : 4294967295;
} while (false);
do {
$l10 = $l15;
$t725 = ($l10 === 4294967295);
if ($t725) { break 1; }
do {
$t726 = $l16;
if ($t726) { break 1; }
do {
do {
$t727 = (($l9 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t727 < 0 || $t727 + 4 > $__astroPHP_N) __oob($t727);
$l14 = unpack('V', $__astroPHP_M, $t727)[1];
$t728 = ($l14 >= 128);
if ($t728) { break 1; }
$l14 = 1;
break 2;
} while (false);
do {
$t729 = ($l14 >= 2048);
if ($t729) { break 1; }
$l14 = 2;
break 2;
} while (false);
$l14 = (($l14 < 65536)) ? 3 : 4;
} while (false);
$t730 = $l5 + 112; $t731 = ($l7 + 2) & 0xFFFFFFFF; if ($t730 < 0 || $t730 + 4 > $__astroPHP_N) __oob($t730);
$__astroPHP_M[$t730] = chr($t731 & 255); $__astroPHP_M[$t730 + 1] = chr(($t731 >> 8) & 255); $__astroPHP_M[$t730 + 2] = chr(($t731 >> 16) & 255); $__astroPHP_M[$t730 + 3] = chr(($t731 >> 24) & 255);
$t732 = $l5 + 116; $t733 = ($l14 + $l18) & 0xFFFFFFFF; if ($t732 < 0 || $t732 + 4 > $__astroPHP_N) __oob($t732);
$__astroPHP_M[$t732] = chr($t733 & 255); $__astroPHP_M[$t732 + 1] = chr(($t733 >> 8) & 255); $__astroPHP_M[$t732 + 2] = chr(($t733 >> 16) & 255); $__astroPHP_M[$t732 + 3] = chr(($t733 >> 24) & 255);
} while (false);
$l15 = (($l10 > 57)) ? ((((($l10 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l10 + 4294967248) & 0xFFFFFFFF);
$t734 = ($l15 > 15);
if ($t734) { break 1; }
$l10 = 4294967295;
do {
$t735 = $l5 + 112; if ($t735 < 0 || $t735 + 4 > $__astroPHP_N) __oob($t735);
$l16 = unpack('V', $__astroPHP_M, $t735)[1];
$l18 = (int)(($l16 >= $l12));
$t736 = $l18;
if ($t736) { break 1; }
$t737 = (($l9 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t737 < 0 || $t737 + 4 > $__astroPHP_N) __oob($t737);
$l10 = unpack('V', $__astroPHP_M, $t737)[1];
} while (false);
$l14 = 4294967295;
do {
$l10 = $l10;
$t738 = ($l10 === 4294967295);
if ($t738) { break 1; }
$l14 = ((($l10 > 96)) ? ((int)(($l10 < 103))) : ((($l10 > 64)) ? ((int)(($l10 < 71))) : ((int)(((($l10 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l10 : 4294967295;
} while (false);
$l10 = $l14;
$t739 = ($l10 === 4294967295);
if ($t739) { break 1; }
do {
$t740 = $l18;
if ($t740) { break 1; }
do {
do {
$t741 = (($l9 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t741 < 0 || $t741 + 4 > $__astroPHP_N) __oob($t741);
$l14 = unpack('V', $__astroPHP_M, $t741)[1];
$t742 = ($l14 >= 128);
if ($t742) { break 1; }
$l14 = 1;
break 2;
} while (false);
do {
$t743 = ($l14 >= 2048);
if ($t743) { break 1; }
$l14 = 2;
break 2;
} while (false);
$l14 = (($l14 < 65536)) ? 3 : 4;
} while (false);
$t744 = $l5 + 112; $t745 = ($l16 + 1) & 0xFFFFFFFF; if ($t744 < 0 || $t744 + 4 > $__astroPHP_N) __oob($t744);
$__astroPHP_M[$t744] = chr($t745 & 255); $__astroPHP_M[$t744 + 1] = chr(($t745 >> 8) & 255); $__astroPHP_M[$t744 + 2] = chr(($t745 >> 16) & 255); $__astroPHP_M[$t744 + 3] = chr(($t745 >> 24) & 255);
$t746 = $l5 + 116; if ($t746 < 0 || $t746 + 4 > $__astroPHP_N) __oob($t746);
$t747 = $l5 + 116; $t748 = ((unpack('V', $__astroPHP_M, $t746)[1]) + $l14) & 0xFFFFFFFF; if ($t747 < 0 || $t747 + 4 > $__astroPHP_N) __oob($t747);
$__astroPHP_M[$t747] = chr($t748 & 255); $__astroPHP_M[$t747 + 1] = chr(($t748 >> 8) & 255); $__astroPHP_M[$t747 + 2] = chr(($t748 >> 16) & 255); $__astroPHP_M[$t747 + 3] = chr(($t748 >> 24) & 255);
} while (false);
$l10 = (($l10 > 57)) ? ((((($l10 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l10 + 4294967248) & 0xFFFFFFFF);
$t749 = ($l10 < 16);
if ($t749) { break 3; }
} while (false);
$t750 = $l5 + 116; $t751 = $l13; if ($t750 < 0 || $t750 + 4 > $__astroPHP_N) __oob($t750);
$__astroPHP_M[$t750] = chr($t751 & 255); $__astroPHP_M[$t750 + 1] = chr(($t751 >> 8) & 255); $__astroPHP_M[$t750 + 2] = chr(($t751 >> 16) & 255); $__astroPHP_M[$t750 + 3] = chr(($t751 >> 24) & 255);
$t752 = $l5 + 112; $t753 = $l7; if ($t752 < 0 || $t752 + 4 > $__astroPHP_N) __oob($t752);
$__astroPHP_M[$t752] = chr($t753 & 255); $__astroPHP_M[$t752 + 1] = chr(($t753 >> 8) & 255); $__astroPHP_M[$t752 + 2] = chr(($t753 >> 16) & 255); $__astroPHP_M[$t752 + 3] = chr(($t753 >> 24) & 255);
} while (false);
$t754 = $l5 + 116; if ($t754 < 0 || $t754 + 4 > $__astroPHP_N) __oob($t754);
$l16 = unpack('V', $__astroPHP_M, $t754)[1];
$t755 = $l5 + 112; if ($t755 < 0 || $t755 + 4 > $__astroPHP_N) __oob($t755);
$l14 = unpack('V', $__astroPHP_M, $t755)[1];
$t756 = ($l14 >= $l12);
if ($t756) { break 7; }
$t757 = (($l9 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t757 < 0 || $t757 + 4 > $__astroPHP_N) __oob($t757);
$t758 = ((unpack('V', $__astroPHP_M, $t757)[1]) !== 117);
if ($t758) { break 7; }
$l10 = ($l14 + 1) & 0xFFFFFFFF;
$t759 = $l5 + 112; $t760 = $l10; if ($t759 < 0 || $t759 + 4 > $__astroPHP_N) __oob($t759);
$__astroPHP_M[$t759] = chr($t760 & 255); $__astroPHP_M[$t759 + 1] = chr(($t760 >> 8) & 255); $__astroPHP_M[$t759 + 2] = chr(($t760 >> 16) & 255); $__astroPHP_M[$t759 + 3] = chr(($t760 >> 24) & 255);
$l15 = ($l16 + 1) & 0xFFFFFFFF;
$t761 = $l5 + 116; $t762 = $l15; if ($t761 < 0 || $t761 + 4 > $__astroPHP_N) __oob($t761);
$__astroPHP_M[$t761] = chr($t762 & 255); $__astroPHP_M[$t761 + 1] = chr(($t762 >> 8) & 255); $__astroPHP_M[$t761 + 2] = chr(($t762 >> 16) & 255); $__astroPHP_M[$t761 + 3] = chr(($t762 >> 24) & 255);
$l7 = 4294967295;
do {
$t763 = ($l10 >= $l12);
if ($t763) { break 1; }
$t764 = (($l9 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t764 < 0 || $t764 + 4 > $__astroPHP_N) __oob($t764);
$l7 = unpack('V', $__astroPHP_M, $t764)[1];
} while (false);
$l13 = 4294967295;
do {
$l7 = $l7;
$t765 = ($l7 === 4294967295);
if ($t765) { break 1; }
$l13 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
$l7 = $l13;
$t766 = ($l7 === 4294967295);
if ($t766) { break 6; }
$l13 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$t767 = ($l13 > 15);
if ($t767) { break 6; }
$t768 = ($l10 < $l12);
if ($t768) { break 3; }
$l7 = $l15;
$l10 = $l10;
break 4;
} while (false);
$l7 = $l10 | (($l15 << (4 & 31)) & 0xFFFFFFFF);
$l9 = 2;
break 10;
} while (false);
$t769 = $l5 + 104; if ($t769 < 0 || $t769 + 4 > $__astroPHP_N) __oob($t769);
$l9 = unpack('V', $__astroPHP_M, $t769)[1];
$t770 = C1724::f1724(1117233, 33, ($l9 + $l6) & 0xFFFFFFFF, ($l9 + $l7) & 0xFFFFFFFF);
$l7 = $t770;
$l9 = 254;
break 9;
} while (false);
do {
do {
$t771 = (($l9 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t771 < 0 || $t771 + 4 > $__astroPHP_N) __oob($t771);
$l7 = unpack('V', $__astroPHP_M, $t771)[1];
$t772 = ($l7 >= 128);
if ($t772) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t773 = ($l7 >= 2048);
if ($t773) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$l10 = ($l14 + 2) & 0xFFFFFFFF;
$t774 = $l5 + 112; $t775 = $l10; if ($t774 < 0 || $t774 + 4 > $__astroPHP_N) __oob($t774);
$__astroPHP_M[$t774] = chr($t775 & 255); $__astroPHP_M[$t774 + 1] = chr(($t775 >> 8) & 255); $__astroPHP_M[$t774 + 2] = chr(($t775 >> 16) & 255); $__astroPHP_M[$t774 + 3] = chr(($t775 >> 24) & 255);
$l7 = ($l7 + $l15) & 0xFFFFFFFF;
$t776 = $l5 + 116; $t777 = $l7; if ($t776 < 0 || $t776 + 4 > $__astroPHP_N) __oob($t776);
$__astroPHP_M[$t776] = chr($t777 & 255); $__astroPHP_M[$t776 + 1] = chr(($t777 >> 8) & 255); $__astroPHP_M[$t776 + 2] = chr(($t777 >> 16) & 255); $__astroPHP_M[$t776 + 3] = chr(($t777 >> 24) & 255);
$l7 = $l7;
$l10 = $l10;
} while (false);
$l18 = $l7;
$l7 = 4294967295;
do {
$l15 = $l10;
$l17 = (int)(($l15 >= $l12));
$t778 = $l17;
if ($t778) { break 1; }
$t779 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t779 < 0 || $t779 + 4 > $__astroPHP_N) __oob($t779);
$l7 = unpack('V', $__astroPHP_M, $t779)[1];
} while (false);
$l10 = 4294967295;
do {
$l7 = $l7;
$t780 = ($l7 === 4294967295);
if ($t780) { break 1; }
$l10 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
$l7 = $l10;
$t781 = ($l7 === 4294967295);
if ($t781) { break 2; }
$l19 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$t782 = ($l19 > 15);
if ($t782) { break 2; }
do {
do {
$t783 = ($l17 === 0);
if ($t783) { break 1; }
$l7 = $l18;
$l10 = $l15;
break 2;
} while (false);
do {
do {
$t784 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t784 < 0 || $t784 + 4 > $__astroPHP_N) __oob($t784);
$l7 = unpack('V', $__astroPHP_M, $t784)[1];
$t785 = ($l7 >= 128);
if ($t785) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t786 = ($l7 >= 2048);
if ($t786) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$l10 = ($l15 + 1) & 0xFFFFFFFF;
$t787 = $l5 + 112; $t788 = $l10; if ($t787 < 0 || $t787 + 4 > $__astroPHP_N) __oob($t787);
$__astroPHP_M[$t787] = chr($t788 & 255); $__astroPHP_M[$t787 + 1] = chr(($t788 >> 8) & 255); $__astroPHP_M[$t787 + 2] = chr(($t788 >> 16) & 255); $__astroPHP_M[$t787 + 3] = chr(($t788 >> 24) & 255);
$l7 = ($l7 + $l18) & 0xFFFFFFFF;
$t789 = $l5 + 116; $t790 = $l7; if ($t789 < 0 || $t789 + 4 > $__astroPHP_N) __oob($t789);
$__astroPHP_M[$t789] = chr($t790 & 255); $__astroPHP_M[$t789 + 1] = chr(($t790 >> 8) & 255); $__astroPHP_M[$t789 + 2] = chr(($t790 >> 16) & 255); $__astroPHP_M[$t789 + 3] = chr(($t790 >> 24) & 255);
$l7 = $l7;
$l10 = $l10;
} while (false);
$l18 = $l7;
$l7 = 4294967295;
do {
$l15 = $l10;
$l17 = (int)(($l15 >= $l12));
$t791 = $l17;
if ($t791) { break 1; }
$t792 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t792 < 0 || $t792 + 4 > $__astroPHP_N) __oob($t792);
$l7 = unpack('V', $__astroPHP_M, $t792)[1];
} while (false);
$l10 = 4294967295;
do {
$l7 = $l7;
$t793 = ($l7 === 4294967295);
if ($t793) { break 1; }
$l10 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
$l7 = $l10;
$t794 = ($l7 === 4294967295);
if ($t794) { break 2; }
$l20 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$t795 = ($l20 > 15);
if ($t795) { break 2; }
do {
do {
$t796 = ($l17 === 0);
if ($t796) { break 1; }
$l7 = $l18;
$l10 = $l15;
break 2;
} while (false);
do {
do {
$t797 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t797 < 0 || $t797 + 4 > $__astroPHP_N) __oob($t797);
$l7 = unpack('V', $__astroPHP_M, $t797)[1];
$t798 = ($l7 >= 128);
if ($t798) { break 1; }
$l7 = 1;
break 2;
} while (false);
do {
$t799 = ($l7 >= 2048);
if ($t799) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$l10 = ($l15 + 1) & 0xFFFFFFFF;
$t800 = $l5 + 112; $t801 = $l10; if ($t800 < 0 || $t800 + 4 > $__astroPHP_N) __oob($t800);
$__astroPHP_M[$t800] = chr($t801 & 255); $__astroPHP_M[$t800 + 1] = chr(($t801 >> 8) & 255); $__astroPHP_M[$t800 + 2] = chr(($t801 >> 16) & 255); $__astroPHP_M[$t800 + 3] = chr(($t801 >> 24) & 255);
$l7 = ($l7 + $l18) & 0xFFFFFFFF;
$t802 = $l5 + 116; $t803 = $l7; if ($t802 < 0 || $t802 + 4 > $__astroPHP_N) __oob($t802);
$__astroPHP_M[$t802] = chr($t803 & 255); $__astroPHP_M[$t802 + 1] = chr(($t803 >> 8) & 255); $__astroPHP_M[$t802 + 2] = chr(($t803 >> 16) & 255); $__astroPHP_M[$t802 + 3] = chr(($t803 >> 24) & 255);
$l7 = $l7;
$l10 = $l10;
} while (false);
$l17 = $l7;
$l7 = 4294967295;
do {
$l15 = $l10;
$l18 = (int)(($l15 >= $l12));
$t804 = $l18;
if ($t804) { break 1; }
$t805 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t805 < 0 || $t805 + 4 > $__astroPHP_N) __oob($t805);
$l7 = unpack('V', $__astroPHP_M, $t805)[1];
} while (false);
$l10 = 4294967295;
do {
$l7 = $l7;
$t806 = ($l7 === 4294967295);
if ($t806) { break 1; }
$l10 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
$l7 = $l10;
$t807 = ($l7 === 4294967295);
if ($t807) { break 2; }
$l7 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$t808 = ($l7 > 15);
if ($t808) { break 2; }
$l7 = $l7 | ((($l20 | ((($l19 << (4 & 31)) & 0xFFFFFFFF) | (($l13 << (8 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
do {
$t809 = ($l18 === 0);
if ($t809) { break 1; }
$l10 = 1;
$l7 = $l7;
break 5;
} while (false);
$l10 = 1;
do {
$t810 = (($l9 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t810 < 0 || $t810 + 4 > $__astroPHP_N) __oob($t810);
$l9 = unpack('V', $__astroPHP_M, $t810)[1];
$t811 = ($l9 < 128);
if ($t811) { break 1; }
$l10 = 2;
$t812 = ($l9 < 2048);
if ($t812) { break 1; }
$l10 = (($l9 < 65536)) ? 3 : 4;
} while (false);
$t813 = $l5 + 112; $t814 = ($l15 + 1) & 0xFFFFFFFF; if ($t813 < 0 || $t813 + 4 > $__astroPHP_N) __oob($t813);
$__astroPHP_M[$t813] = chr($t814 & 255); $__astroPHP_M[$t813 + 1] = chr(($t814 >> 8) & 255); $__astroPHP_M[$t813 + 2] = chr(($t814 >> 16) & 255); $__astroPHP_M[$t813 + 3] = chr(($t814 >> 24) & 255);
$t815 = $l5 + 116; $t816 = ($l10 + $l17) & 0xFFFFFFFF; if ($t815 < 0 || $t815 + 4 > $__astroPHP_N) __oob($t815);
$__astroPHP_M[$t815] = chr($t816 & 255); $__astroPHP_M[$t815 + 1] = chr(($t816 >> 8) & 255); $__astroPHP_M[$t815 + 2] = chr(($t816 >> 16) & 255); $__astroPHP_M[$t815 + 3] = chr(($t816 >> 24) & 255);
$l10 = 1;
$l7 = $l7;
break 4;
} while (false);
$t817 = $l5 + 104; if ($t817 < 0 || $t817 + 4 > $__astroPHP_N) __oob($t817);
$l7 = unpack('V', $__astroPHP_M, $t817)[1];
$t818 = $l5 + 116; if ($t818 < 0 || $t818 + 4 > $__astroPHP_N) __oob($t818);
$t819 = C1724::f1724(1117212, 21, ($l7 + $l6) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t818)[1]) + $l7) & 0xFFFFFFFF);
$l7 = $t819;
$l9 = 254;
break 6;
} while (false);
$t820 = $l5 + 116; $t821 = $l16; if ($t820 < 0 || $t820 + 4 > $__astroPHP_N) __oob($t820);
$__astroPHP_M[$t820] = chr($t821 & 255); $__astroPHP_M[$t820 + 1] = chr(($t821 >> 8) & 255); $__astroPHP_M[$t820 + 2] = chr(($t821 >> 16) & 255); $__astroPHP_M[$t820 + 3] = chr(($t821 >> 24) & 255);
$t822 = $l5 + 112; $t823 = $l14; if ($t822 < 0 || $t822 + 4 > $__astroPHP_N) __oob($t822);
$__astroPHP_M[$t822] = chr($t823 & 255); $__astroPHP_M[$t822 + 1] = chr(($t823 >> 8) & 255); $__astroPHP_M[$t822 + 2] = chr(($t823 >> 16) & 255); $__astroPHP_M[$t822 + 3] = chr(($t823 >> 24) & 255);
} while (false);
do {
$t824 = $l5 + 112; if ($t824 < 0 || $t824 + 4 > $__astroPHP_N) __oob($t824);
$l7 = unpack('V', $__astroPHP_M, $t824)[1];
$t825 = ($l7 >= $l12);
if ($t825) { break 1; }
$t826 = (($l9 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t826 < 0 || $t826 + 4 > $__astroPHP_N) __oob($t826);
$t827 = ((unpack('V', $__astroPHP_M, $t826)[1]) !== 117);
if ($t827) { break 1; }
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t828 = $l5 + 112; $t829 = $l10; if ($t828 < 0 || $t828 + 4 > $__astroPHP_N) __oob($t828);
$__astroPHP_M[$t828] = chr($t829 & 255); $__astroPHP_M[$t828 + 1] = chr(($t829 >> 8) & 255); $__astroPHP_M[$t828 + 2] = chr(($t829 >> 16) & 255); $__astroPHP_M[$t828 + 3] = chr(($t829 >> 24) & 255);
$t830 = $l5 + 116; if ($t830 < 0 || $t830 + 4 > $__astroPHP_N) __oob($t830);
$l13 = unpack('V', $__astroPHP_M, $t830)[1];
$t831 = $l5 + 116; $t832 = ($l13 + 1) & 0xFFFFFFFF; if ($t831 < 0 || $t831 + 4 > $__astroPHP_N) __oob($t831);
$__astroPHP_M[$t831] = chr($t832 & 255); $__astroPHP_M[$t831 + 1] = chr(($t832 >> 8) & 255); $__astroPHP_M[$t831 + 2] = chr(($t832 >> 16) & 255); $__astroPHP_M[$t831 + 3] = chr(($t832 >> 24) & 255);
do {
$t833 = ($l10 >= $l12);
if ($t833) { break 1; }
$t834 = (($l9 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t834 < 0 || $t834 + 4 > $__astroPHP_N) __oob($t834);
$t835 = ((unpack('V', $__astroPHP_M, $t834)[1]) !== 123);
if ($t835) { break 1; }
$l20 = ($l7 + 2) & 0xFFFFFFFF;
$t836 = $l5 + 112; $t837 = $l20; if ($t836 < 0 || $t836 + 4 > $__astroPHP_N) __oob($t836);
$__astroPHP_M[$t836] = chr($t837 & 255); $__astroPHP_M[$t836 + 1] = chr(($t837 >> 8) & 255); $__astroPHP_M[$t836 + 2] = chr(($t837 >> 16) & 255); $__astroPHP_M[$t836 + 3] = chr(($t837 >> 24) & 255);
$l21 = ($l13 + 2) & 0xFFFFFFFF;
$t838 = $l5 + 116; $t839 = $l21; if ($t838 < 0 || $t838 + 4 > $__astroPHP_N) __oob($t838);
$__astroPHP_M[$t838] = chr($t839 & 255); $__astroPHP_M[$t838 + 1] = chr(($t839 >> 8) & 255); $__astroPHP_M[$t838 + 2] = chr(($t839 >> 16) & 255); $__astroPHP_M[$t838 + 3] = chr(($t839 >> 24) & 255);
$l7 = $l21;
$l13 = $l20;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l19 = $l7;
$l18 = $l13;
$l17 = ($l9 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = $l10;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l7;
$l7 = 4294967295;
do {
$l15 = (int)(($l18 >= $l12));
$t840 = $l15;
if ($t840) { break 1; }
$t841 = $l17; if ($t841 < 0 || $t841 + 4 > $__astroPHP_N) __oob($t841);
$l7 = unpack('V', $__astroPHP_M, $t841)[1];
} while (false);
$l13 = 4294967295;
do {
$l7 = $l7;
$t842 = ($l7 === 4294967295);
if ($t842) { break 1; }
$l13 = ((($l7 > 96)) ? ((int)(($l7 < 103))) : ((($l7 > 64)) ? ((int)(($l7 < 71))) : ((int)(((($l7 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l7 : 4294967295;
} while (false);
$l7 = $l13;
$t843 = ($l7 === 4294967295);
if ($t843) { break 2; }
$l7 = (($l7 > 57)) ? ((((($l7 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l7 + 4294967248) & 0xFFFFFFFF);
$t844 = ($l7 > 15);
if ($t844) { break 2; }
$t845 = ($l10 >= 268435456);
if ($t845) { break 5; }
$l10 = $l7 | (($l10 << (4 & 31)) & 0xFFFFFFFF);
$l7 = $l10;
$t846 = $l15;
if ($t846) { continue 1; }
break;
}
$t847 = $l17; if ($t847 < 0 || $t847 + 4 > $__astroPHP_N) __oob($t847);
$l7 = unpack('V', $__astroPHP_M, $t847)[1];
$t848 = ($l7 >= 128);
if ($t848) { break 2; }
$l7 = 1;
break 3;
} while (false);
$t849 = $l5 + 116; $t850 = $l19; if ($t849 < 0 || $t849 + 4 > $__astroPHP_N) __oob($t849);
$__astroPHP_M[$t849] = chr($t850 & 255); $__astroPHP_M[$t849 + 1] = chr(($t850 >> 8) & 255); $__astroPHP_M[$t849 + 2] = chr(($t850 >> 16) & 255); $__astroPHP_M[$t849 + 3] = chr(($t850 >> 24) & 255);
$t851 = $l5 + 112; $t852 = $l18; if ($t851 < 0 || $t851 + 4 > $__astroPHP_N) __oob($t851);
$__astroPHP_M[$t851] = chr($t852 & 255); $__astroPHP_M[$t851 + 1] = chr(($t852 >> 8) & 255); $__astroPHP_M[$t851 + 2] = chr(($t852 >> 16) & 255); $__astroPHP_M[$t851 + 3] = chr(($t852 >> 24) & 255);
$l7 = $l10;
$l10 = ((int)(($l18 !== $l20))) | ((int)(($l19 !== $l21)));
break 5;
} while (false);
do {
$t853 = ($l7 >= 2048);
if ($t853) { break 1; }
$l7 = 2;
break 2;
} while (false);
$l7 = (($l7 < 65536)) ? 3 : 4;
} while (false);
$l7 = ($l7 + $l19) & 0xFFFFFFFF;
$l13 = ($l18 + 1) & 0xFFFFFFFF;
$l10 = $l10;
continue 2;
} while (false);
break;
}
$t854 = $l5 + 112; $t855 = $l18; if ($t854 < 0 || $t854 + 4 > $__astroPHP_N) __oob($t854);
$__astroPHP_M[$t854] = chr($t855 & 255); $__astroPHP_M[$t854 + 1] = chr(($t855 >> 8) & 255); $__astroPHP_M[$t854 + 2] = chr(($t855 >> 16) & 255); $__astroPHP_M[$t854 + 3] = chr(($t855 >> 24) & 255);
$t856 = $l5 + 104; if ($t856 < 0 || $t856 + 4 > $__astroPHP_N) __oob($t856);
$l7 = unpack('V', $__astroPHP_M, $t856)[1];
$t857 = $l5 + 116; $t858 = $l19; if ($t857 < 0 || $t857 + 4 > $__astroPHP_N) __oob($t857);
$__astroPHP_M[$t857] = chr($t858 & 255); $__astroPHP_M[$t857 + 1] = chr(($t858 >> 8) & 255); $__astroPHP_M[$t857 + 2] = chr(($t858 >> 16) & 255); $__astroPHP_M[$t857 + 3] = chr(($t858 >> 24) & 255);
$t859 = C1725::f1725(($l7 + $l6) & 0xFFFFFFFF, ($l19 + $l7) & 0xFFFFFFFF);
$l7 = $t859;
$l10 = 2;
} while (false);
$l7 = $l7;
do {
$l10 = $l10;
$t860 = ($l10 !== 2);
if ($t860) { break 1; }
$l10 = 2;
$l7 = $l7;
break 4;
} while (false);
$l10 = $l10 & ((int)(($l7 < 1114112)));
$t861 = ($l10 !== 1);
if ($t861) { break 1; }
$t862 = $l5 + 112; if ($t862 < 0 || $t862 + 4 > $__astroPHP_N) __oob($t862);
$l13 = unpack('V', $__astroPHP_M, $t862)[1];
$t863 = ($l13 >= $l12);
if ($t863) { break 1; }
$t864 = (($l9 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t864 < 0 || $t864 + 4 > $__astroPHP_N) __oob($t864);
$t865 = ((unpack('V', $__astroPHP_M, $t864)[1]) !== 125);
if ($t865) { break 1; }
$t866 = $l5 + 112; $t867 = ($l13 + 1) & 0xFFFFFFFF; if ($t866 < 0 || $t866 + 4 > $__astroPHP_N) __oob($t866);
$__astroPHP_M[$t866] = chr($t867 & 255); $__astroPHP_M[$t866 + 1] = chr(($t867 >> 8) & 255); $__astroPHP_M[$t866 + 2] = chr(($t867 >> 16) & 255); $__astroPHP_M[$t866 + 3] = chr(($t867 >> 24) & 255);
$t868 = $l5 + 116; if ($t868 < 0 || $t868 + 4 > $__astroPHP_N) __oob($t868);
$t869 = $l5 + 116; $t870 = ((unpack('V', $__astroPHP_M, $t868)[1]) + 1) & 0xFFFFFFFF; if ($t869 < 0 || $t869 + 4 > $__astroPHP_N) __oob($t869);
$__astroPHP_M[$t869] = chr($t870 & 255); $__astroPHP_M[$t869 + 1] = chr(($t870 >> 8) & 255); $__astroPHP_M[$t869 + 2] = chr(($t870 >> 16) & 255); $__astroPHP_M[$t869 + 3] = chr(($t870 >> 24) & 255);
$l10 = $l10;
$l7 = $l7;
break 3;
} while (false);
$t871 = $l5 + 116; $t872 = $l16; if ($t871 < 0 || $t871 + 4 > $__astroPHP_N) __oob($t871);
$__astroPHP_M[$t871] = chr($t872 & 255); $__astroPHP_M[$t871 + 1] = chr(($t872 >> 8) & 255); $__astroPHP_M[$t871 + 2] = chr(($t872 >> 16) & 255); $__astroPHP_M[$t871 + 3] = chr(($t872 >> 24) & 255);
$t873 = $l5 + 112; $t874 = $l14; if ($t873 < 0 || $t873 + 4 > $__astroPHP_N) __oob($t873);
$__astroPHP_M[$t873] = chr($t874 & 255); $__astroPHP_M[$t873 + 1] = chr(($t874 >> 8) & 255); $__astroPHP_M[$t873 + 2] = chr(($t874 >> 16) & 255); $__astroPHP_M[$t873 + 3] = chr(($t874 >> 24) & 255);
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
} while (false);
$l12 = $l7;
$l7 = $l12;
$l9 = 1;
do {
do {
$t875 = $l10;
if ($t875 === 0) { break 2; } elseif ($t875 === 1) { break 5; } elseif ($t875 === 2) { break 1; } else { break 5; }
} while (false);
$l7 = $l12;
$l9 = 254;
break 4;
} while (false);
$l9 = 255;
break 3;
} while (false);
$l7 = $l10;
$l9 = 0;
break 2;
} while (false);
$l7 = $l10;
$l9 = 0;
} while (false);
$l10 = $l9;
$l9 = $l10;
$l22 = $l23;
$l12 = $l7;
$l7 = $l12;
do {
do {
$t876 = ($l10 + 4294967042) & 0xFFFFFFFF;
if ($t876 === 0) { break 6; } elseif ($t876 === 1) { break 2; } else { break 1; }
} while (false);
$l9 = $l10;
$t877 = $l5 + 116; if ($t877 < 0 || $t877 + 4 > $__astroPHP_N) __oob($t877);
$l22 = ($l12 << (32 & 63)) | (unpack('V', $__astroPHP_M, $t877)[1]);
break 3;
} while (false);
$t878 = $l5 + 116; $t879 = $l6; if ($t878 < 0 || $t878 + 4 > $__astroPHP_N) __oob($t878);
$__astroPHP_M[$t878] = chr($t879 & 255); $__astroPHP_M[$t878 + 1] = chr(($t879 >> 8) & 255); $__astroPHP_M[$t878 + 2] = chr(($t879 >> 16) & 255); $__astroPHP_M[$t878 + 3] = chr(($t879 >> 24) & 255);
$t880 = $l5 + 112; $t881 = $l8; if ($t880 < 0 || $t880 + 4 > $__astroPHP_N) __oob($t880);
$__astroPHP_M[$t880] = chr($t881 & 255); $__astroPHP_M[$t880 + 1] = chr(($t881 >> 8) & 255); $__astroPHP_M[$t880 + 2] = chr(($t881 >> 16) & 255); $__astroPHP_M[$t880 + 3] = chr(($t881 >> 24) & 255);
} while (false);
$t882 = $l5 + 116; if ($t882 < 0 || $t882 + 4 > $__astroPHP_N) __oob($t882);
$l8 = unpack('V', $__astroPHP_M, $t882)[1];
$t883 = $l5 + 112; if ($t883 < 0 || $t883 + 4 > $__astroPHP_N) __oob($t883);
$l7 = unpack('V', $__astroPHP_M, $t883)[1];
$t884 = $l5 + 100; if ($t884 < 0 || $t884 + 4 > $__astroPHP_N) __oob($t884);
$l9 = unpack('V', $__astroPHP_M, $t884)[1];
$t885 = ($l7 >= $l9);
if ($t885) { break 2; }
$t886 = $l5 + 96; if ($t886 < 0 || $t886 + 4 > $__astroPHP_N) __oob($t886);
$l10 = unpack('V', $__astroPHP_M, $t886)[1];
$t887 = (($l10 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t887 < 0 || $t887 + 4 > $__astroPHP_N) __oob($t887);
$t888 = ((unpack('V', $__astroPHP_M, $t887)[1]) !== 92);
if ($t888) { break 2; }
$l12 = ($l7 + 1) & 0xFFFFFFFF;
$t889 = $l5 + 112; $t890 = $l12; if ($t889 < 0 || $t889 + 4 > $__astroPHP_N) __oob($t889);
$__astroPHP_M[$t889] = chr($t890 & 255); $__astroPHP_M[$t889 + 1] = chr(($t890 >> 8) & 255); $__astroPHP_M[$t889 + 2] = chr(($t890 >> 16) & 255); $__astroPHP_M[$t889 + 3] = chr(($t890 >> 24) & 255);
$t891 = $l5 + 116; $t892 = ($l8 + 1) & 0xFFFFFFFF; if ($t891 < 0 || $t891 + 4 > $__astroPHP_N) __oob($t891);
$__astroPHP_M[$t891] = chr($t892 & 255); $__astroPHP_M[$t891 + 1] = chr(($t892 >> 8) & 255); $__astroPHP_M[$t891 + 2] = chr(($t892 >> 16) & 255); $__astroPHP_M[$t891 + 3] = chr(($t892 >> 24) & 255);
$t893 = ($l12 >= $l9);
if ($t893) { break 2; }
do {
do {
do {
do {
do {
do {
do {
do {
$t894 = (($l10 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t894 < 0 || $t894 + 4 > $__astroPHP_N) __oob($t894);
$l12 = unpack('V', $__astroPHP_M, $t894)[1];
$t895 = ($l12 + 4294967286) & 0xFFFFFFFF;
if ($t895 === 0) { break 6; } elseif ($t895 === 1) { break 10; } elseif ($t895 === 2) { break 10; } elseif ($t895 === 3) { break 2; } else { break 1; }
} while (false);
$t896 = ($l12 + 4294959064) & 0xFFFFFFFF;
if ($t896 === 0) { break 2; } elseif ($t896 === 1) { break 3; } else { break 9; }
} while (false);
do {
$l11 = ($l7 + 2) & 0xFFFFFFFF;
$t897 = ($l11 >= $l9);
if ($t897) { break 1; }
$t898 = (($l10 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t898 < 0 || $t898 + 4 > $__astroPHP_N) __oob($t898);
$t899 = ((unpack('V', $__astroPHP_M, $t898)[1]) === 10);
if ($t899) { break 4; }
} while (false);
$t900 = $l5 + 116; $t901 = ($l8 + 2) & 0xFFFFFFFF; if ($t900 < 0 || $t900 + 4 > $__astroPHP_N) __oob($t900);
$__astroPHP_M[$t900] = chr($t901 & 255); $__astroPHP_M[$t900 + 1] = chr(($t901 >> 8) & 255); $__astroPHP_M[$t900 + 2] = chr(($t901 >> 16) & 255); $__astroPHP_M[$t900 + 3] = chr(($t901 >> 24) & 255);
$l7 = $l11;
$l22 = 55834574848;
break 5;
} while (false);
$t902 = $l5 + 116; $t903 = ($l8 + 4) & 0xFFFFFFFF; if ($t902 < 0 || $t902 + 4 > $__astroPHP_N) __oob($t902);
$__astroPHP_M[$t902] = chr($t903 & 255); $__astroPHP_M[$t902 + 1] = chr(($t903 >> 8) & 255); $__astroPHP_M[$t902 + 2] = chr(($t903 >> 16) & 255); $__astroPHP_M[$t902 + 3] = chr(($t903 >> 24) & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l22 = 35356170780672;
break 4;
} while (false);
$t904 = $l5 + 116; $t905 = ($l8 + 4) & 0xFFFFFFFF; if ($t904 < 0 || $t904 + 4 > $__astroPHP_N) __oob($t904);
$__astroPHP_M[$t904] = chr($t905 & 255); $__astroPHP_M[$t904 + 1] = chr(($t905 >> 8) & 255); $__astroPHP_M[$t904 + 2] = chr(($t905 >> 16) & 255); $__astroPHP_M[$t904 + 3] = chr(($t905 >> 24) & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l22 = 35360465747968;
break 3;
} while (false);
$l11 = ($l7 + 2) & 0xFFFFFFFF;
$t906 = $l5 + 112; $t907 = $l11; if ($t906 < 0 || $t906 + 4 > $__astroPHP_N) __oob($t906);
$__astroPHP_M[$t906] = chr($t907 & 255); $__astroPHP_M[$t906 + 1] = chr(($t907 >> 8) & 255); $__astroPHP_M[$t906 + 2] = chr(($t907 >> 16) & 255); $__astroPHP_M[$t906 + 3] = chr(($t907 >> 24) & 255);
$t908 = $l5 + 116; $t909 = ($l8 + 2) & 0xFFFFFFFF; if ($t908 < 0 || $t908 + 4 > $__astroPHP_N) __oob($t908);
$__astroPHP_M[$t908] = chr($t909 & 255); $__astroPHP_M[$t908 + 1] = chr(($t909 >> 8) & 255); $__astroPHP_M[$t908 + 2] = chr(($t909 >> 16) & 255); $__astroPHP_M[$t908 + 3] = chr(($t909 >> 24) & 255);
$l22 = 42949672960;
$t910 = ($l11 >= $l9);
if ($t910) { break 3; }
do {
do {
$t911 = (($l10 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t911 < 0 || $t911 + 4 > $__astroPHP_N) __oob($t911);
$l8 = unpack('V', $__astroPHP_M, $t911)[1];
$t912 = ($l8 >= 128);
if ($t912) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t913 = ($l8 >= 2048);
if ($t913) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l8 < 65536)) ? 3 : 4;
} while (false);
$t914 = $l5 + 116; if ($t914 < 0 || $t914 + 4 > $__astroPHP_N) __oob($t914);
$t915 = $l5 + 116; $t916 = ((unpack('V', $__astroPHP_M, $t914)[1]) + $l8) & 0xFFFFFFFF; if ($t915 < 0 || $t915 + 4 > $__astroPHP_N) __oob($t915);
$__astroPHP_M[$t915] = chr($t916 & 255); $__astroPHP_M[$t915 + 1] = chr(($t916 >> 8) & 255); $__astroPHP_M[$t915 + 2] = chr(($t916 >> 16) & 255); $__astroPHP_M[$t915 + 3] = chr(($t916 >> 24) & 255);
$l7 = ($l7 + 3) & 0xFFFFFFFF;
$l22 = 42949672960;
break 2;
} while (false);
$t917 = $l5 + 116; $t918 = ($l8 + 2) & 0xFFFFFFFF; if ($t917 < 0 || $t917 + 4 > $__astroPHP_N) __oob($t917);
$__astroPHP_M[$t917] = chr($t918 & 255); $__astroPHP_M[$t917 + 1] = chr(($t918 >> 8) & 255); $__astroPHP_M[$t917 + 2] = chr(($t918 >> 16) & 255); $__astroPHP_M[$t917 + 3] = chr(($t918 >> 24) & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l22 = 42949672960;
} while (false);
$t919 = $l5 + 112; $t920 = $l7; if ($t919 < 0 || $t919 + 4 > $__astroPHP_N) __oob($t919);
$__astroPHP_M[$t919] = chr($t920 & 255); $__astroPHP_M[$t919 + 1] = chr(($t920 >> 8) & 255); $__astroPHP_M[$t919 + 2] = chr(($t920 >> 16) & 255); $__astroPHP_M[$t919 + 3] = chr(($t920 >> 24) & 255);
$l22 = $l22;
} while (false);
$l9 = 0;
$t921 = $l5 + 116; if ($t921 < 0 || $t921 + 4 > $__astroPHP_N) __oob($t921);
$l22 = $l22 | (unpack('V', $__astroPHP_M, $t921)[1]);
} while (false);
$l7 = $l6;
break 2;
} while (false);
$t922 = $l5 + 116; $t923 = $l8; if ($t922 < 0 || $t922 + 4 > $__astroPHP_N) __oob($t922);
$__astroPHP_M[$t922] = chr($t923 & 255); $__astroPHP_M[$t922 + 1] = chr(($t923 >> 8) & 255); $__astroPHP_M[$t922 + 2] = chr(($t923 >> 16) & 255); $__astroPHP_M[$t922 + 3] = chr(($t923 >> 24) & 255);
$t924 = $l5 + 112; $t925 = $l7; if ($t924 < 0 || $t924 + 4 > $__astroPHP_N) __oob($t924);
$__astroPHP_M[$t924] = chr($t925 & 255); $__astroPHP_M[$t924 + 1] = chr(($t925 >> 8) & 255); $__astroPHP_M[$t924 + 2] = chr(($t925 >> 16) & 255); $__astroPHP_M[$t924 + 3] = chr(($t925 >> 24) & 255);
$l9 = 255;
$l22 = $l23;
$l7 = $l11;
} while (false);
$l7 = $l7;
$l22 = $l22;
do {
do {
do {
$l8 = $l9;
$t926 = ($l8 + 4294967042) & 0xFFFFFFFF;
if ($t926 === 0) { break 1; } elseif ($t926 === 1) { break 3; } else { break 2; }
} while (false);
C112::f112(($l5 + 148) & 0xFFFFFFFF, 4, 16);
$l7 = $l7;
$l9 = 4294967295;
break 4;
} while (false);
$t927 = $l5 + 132; $t928 = $l7; if ($t927 < 0 || $t927 + 4 > $__astroPHP_N) __oob($t927);
$__astroPHP_M[$t927] = chr($t928 & 255); $__astroPHP_M[$t927 + 1] = chr(($t928 >> 8) & 255); $__astroPHP_M[$t927 + 2] = chr(($t928 >> 16) & 255); $__astroPHP_M[$t927 + 3] = chr(($t928 >> 24) & 255);
$t929 = $l5 + 144; $t930 = $l8; if ($t929 < 0 || $t929 + 1 > $__astroPHP_N) __oob($t929);
$__astroPHP_M[$t929] = chr($t930 & 255);
$l24 = (($l8 === 254)) ? $l24 : $l22;
$t931 = $l5 + 136; $t932 = $l24; if ($t931 < 0 || $t931 + 8 > $__astroPHP_N) __oob($t931);
__st64($__astroPHP_M, $t931, $t932);
$t933 = $l5 + 104; if ($t933 < 0 || $t933 + 4 > $__astroPHP_N) __oob($t933);
$t934 = $l5 + 108; if ($t934 < 0 || $t934 + 1 > $__astroPHP_N) __oob($t934);
C1714::f1714(($l5 + 148) & 0xFFFFFFFF, ($l5 + 132) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t933)[1], ord($__astroPHP_M[$t934]));
$l22 = $l22;
$l7 = $l7;
$l24 = $l24;
continue 2;
} while (false);
break;
}
$t935 = $l5 + 156; if ($t935 < 0 || $t935 + 4 > $__astroPHP_N) __oob($t935);
$l8 = unpack('V', $__astroPHP_M, $t935)[1];
$t936 = $l5 + 152; if ($t936 < 0 || $t936 + 4 > $__astroPHP_N) __oob($t936);
$l7 = unpack('V', $__astroPHP_M, $t936)[1];
$t937 = $l5 + 148; if ($t937 < 0 || $t937 + 4 > $__astroPHP_N) __oob($t937);
$l9 = unpack('V', $__astroPHP_M, $t937)[1];
} while (false);
$l7 = $l7;
$l8 = $l8;
do {
do {
do {
do {
$l9 = $l9;
$t938 = ($l9 !== 4294967295);
if ($t938) { break 1; }
$l9 = $l7;
break 2;
} while (false);
$t939 = $l5 + 128; $t940 = $l8; if ($t939 < 0 || $t939 + 4 > $__astroPHP_N) __oob($t939);
$__astroPHP_M[$t939] = chr($t940 & 255); $__astroPHP_M[$t939 + 1] = chr(($t940 >> 8) & 255); $__astroPHP_M[$t939 + 2] = chr(($t940 >> 16) & 255); $__astroPHP_M[$t939 + 3] = chr(($t940 >> 24) & 255);
$t941 = $l5 + 124; $t942 = $l7; if ($t941 < 0 || $t941 + 4 > $__astroPHP_N) __oob($t941);
$__astroPHP_M[$t941] = chr($t942 & 255); $__astroPHP_M[$t941 + 1] = chr(($t942 >> 8) & 255); $__astroPHP_M[$t941 + 2] = chr(($t942 >> 16) & 255); $__astroPHP_M[$t941 + 3] = chr(($t942 >> 24) & 255);
$t943 = $l5 + 120; $t944 = $l9; if ($t943 < 0 || $t943 + 4 > $__astroPHP_N) __oob($t943);
$__astroPHP_M[$t943] = chr($t944 & 255); $__astroPHP_M[$t943 + 1] = chr(($t944 >> 8) & 255); $__astroPHP_M[$t943 + 2] = chr(($t944 >> 16) & 255); $__astroPHP_M[$t943 + 3] = chr(($t944 >> 24) & 255);
$t945 = $l5 + 112; if ($t945 < 0 || $t945 + 4 > $__astroPHP_N) __oob($t945);
$l7 = unpack('V', $__astroPHP_M, $t945)[1];
$t946 = $l5 + 100; if ($t946 < 0 || $t946 + 4 > $__astroPHP_N) __oob($t946);
$l8 = unpack('V', $__astroPHP_M, $t946)[1];
$t947 = ($l7 >= $l8);
if ($t947) { break 3; }
$t948 = $l5 + 96; if ($t948 < 0 || $t948 + 4 > $__astroPHP_N) __oob($t948);
$t949 = (((unpack('V', $__astroPHP_M, $t948)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t949 < 0 || $t949 + 4 > $__astroPHP_N) __oob($t949);
$t950 = ($l3 !== (unpack('V', $__astroPHP_M, $t949)[1]));
if ($t950) { break 3; }
$t951 = $l5 + 116; if ($t951 < 0 || $t951 + 4 > $__astroPHP_N) __oob($t951);
$l9 = ((unpack('V', $__astroPHP_M, $t951)[1]) + 1) & 0xFFFFFFFF;
$t952 = $l5 + 116; $t953 = $l9; if ($t952 < 0 || $t952 + 4 > $__astroPHP_N) __oob($t952);
$__astroPHP_M[$t952] = chr($t953 & 255); $__astroPHP_M[$t952 + 1] = chr(($t953 >> 8) & 255); $__astroPHP_M[$t952 + 2] = chr(($t953 >> 16) & 255); $__astroPHP_M[$t952 + 3] = chr(($t953 >> 24) & 255);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t954 = $l5 + 112; $t955 = $l7; if ($t954 < 0 || $t954 + 4 > $__astroPHP_N) __oob($t954);
$__astroPHP_M[$t954] = chr($t955 & 255); $__astroPHP_M[$t954 + 1] = chr(($t955 >> 8) & 255); $__astroPHP_M[$t954 + 2] = chr(($t955 >> 16) & 255); $__astroPHP_M[$t954 + 3] = chr(($t955 >> 24) & 255);
$t956 = $l5 + 104; if ($t956 < 0 || $t956 + 4 > $__astroPHP_N) __oob($t956);
$l6 = unpack('V', $__astroPHP_M, $t956)[1];
do {
$t957 = ($l7 < $l8);
if ($t957) { break 1; }
C1745::f1745(($l5 + 72) & 0xFFFFFFFF, $l6, $l9);
$t958 = $l5 + 128; if ($t958 < 0 || $t958 + 4 > $__astroPHP_N) __oob($t958);
$l8 = unpack('V', $__astroPHP_M, $t958)[1];
$t959 = $l5 + 124; if ($t959 < 0 || $t959 + 4 > $__astroPHP_N) __oob($t959);
$l9 = unpack('V', $__astroPHP_M, $t959)[1];
$t960 = $l5 + 120; if ($t960 < 0 || $t960 + 4 > $__astroPHP_N) __oob($t960);
$l6 = unpack('V', $__astroPHP_M, $t960)[1];
break 3;
} while (false);
C1743::f1743(($l5 + 64) & 0xFFFFFFFF, ($l6 + $l9) & 0xFFFFFFFF);
$t961 = $l5 + 64; if ($t961 < 0 || $t961 + 4 > $__astroPHP_N) __oob($t961);
$t962 = $l5 + 68; if ($t962 < 0 || $t962 + 4 > $__astroPHP_N) __oob($t962);
$t963 = C1723::f1723(unpack('V', $__astroPHP_M, $t961)[1], unpack('V', $__astroPHP_M, $t962)[1]);
$l7 = $t963;
C112::f112(($l5 + 120) & 0xFFFFFFFF, 4, 16);
$l9 = $l7;
} while (false);
$l6 = 4294967295;
} while (false);
$l7 = $l8;
$l8 = $l9;
$l9 = $l6;
break 2;
} while (false);
$t964 = $l5 + 116; if ($t964 < 0 || $t964 + 4 > $__astroPHP_N) __oob($t964);
$t965 = $l5 + 104; if ($t965 < 0 || $t965 + 4 > $__astroPHP_N) __oob($t965);
C1743::f1743(($l5 + 80) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t964)[1]) + (unpack('V', $__astroPHP_M, $t965)[1])) & 0xFFFFFFFF);
$t966 = $l5 + 80; if ($t966 < 0 || $t966 + 4 > $__astroPHP_N) __oob($t966);
$t967 = $l5 + 84; if ($t967 < 0 || $t967 + 4 > $__astroPHP_N) __oob($t967);
$t968 = C1723::f1723(unpack('V', $__astroPHP_M, $t966)[1], unpack('V', $__astroPHP_M, $t967)[1]);
$l8 = $t968;
C112::f112(($l5 + 120) & 0xFFFFFFFF, 4, 16);
$l8 = $l8;
$l9 = 4294967295;
} while (false);
$l8 = $l8;
$l6 = $l7;
C132::f132(($l5 + 92) & 0xFFFFFFFF);
C950::f950(($l5 + 92) & 0xFFFFFFFF);
do {
$l7 = $l9;
$t969 = ($l7 === 4294967295);
if ($t969) { break 1; }
$l7 = $l7;
$l8 = $l8;
$l9 = $l6;
break 3;
} while (false);
$t970 = $l0; $t971 = 4294967295; if ($t970 < 0 || $t970 + 4 > $__astroPHP_N) __oob($t970);
$__astroPHP_M[$t970] = chr($t971 & 255); $__astroPHP_M[$t970 + 1] = chr(($t971 >> 8) & 255); $__astroPHP_M[$t970 + 2] = chr(($t971 >> 16) & 255); $__astroPHP_M[$t970 + 3] = chr(($t971 >> 24) & 255);
$t972 = $l0 + 4; $t973 = $l8; if ($t972 < 0 || $t972 + 4 > $__astroPHP_N) __oob($t972);
$__astroPHP_M[$t972] = chr($t973 & 255); $__astroPHP_M[$t972 + 1] = chr(($t973 >> 8) & 255); $__astroPHP_M[$t972 + 2] = chr(($t973 >> 16) & 255); $__astroPHP_M[$t972 + 3] = chr(($t973 >> 24) & 255);
break 3;
} while (false);
$t974 = $l5 + 132; if ($t974 < 0 || $t974 + 4 > $__astroPHP_N) __oob($t974);
$l7 = unpack('V', $__astroPHP_M, $t974)[1];
$t975 = $l5 + 136; if ($t975 < 0 || $t975 + 4 > $__astroPHP_N) __oob($t975);
$l8 = unpack('V', $__astroPHP_M, $t975)[1];
$t976 = $l5 + 140; if ($t976 < 0 || $t976 + 4 > $__astroPHP_N) __oob($t976);
$l9 = unpack('V', $__astroPHP_M, $t976)[1];
} while (false);
$t977 = $l0 + 24; $t978 = $l4; if ($t977 < 0 || $t977 + 4 > $__astroPHP_N) __oob($t977);
$__astroPHP_M[$t977] = chr($t978 & 255); $__astroPHP_M[$t977 + 1] = chr(($t978 >> 8) & 255); $__astroPHP_M[$t977 + 2] = chr(($t978 >> 16) & 255); $__astroPHP_M[$t977 + 3] = chr(($t978 >> 24) & 255);
$t979 = $l0 + 20; $t980 = 0; if ($t979 < 0 || $t979 + 4 > $__astroPHP_N) __oob($t979);
$__astroPHP_M[$t979] = chr($t980 & 255); $__astroPHP_M[$t979 + 1] = chr(($t980 >> 8) & 255); $__astroPHP_M[$t979 + 2] = chr(($t980 >> 16) & 255); $__astroPHP_M[$t979 + 3] = chr(($t980 >> 24) & 255);
$t981 = $l0 + 16; $t982 = $l2; if ($t981 < 0 || $t981 + 4 > $__astroPHP_N) __oob($t981);
$__astroPHP_M[$t981] = chr($t982 & 255); $__astroPHP_M[$t981 + 1] = chr(($t982 >> 8) & 255); $__astroPHP_M[$t981 + 2] = chr(($t982 >> 16) & 255); $__astroPHP_M[$t981 + 3] = chr(($t982 >> 24) & 255);
$t983 = $l0 + 12; $t984 = $l1; if ($t983 < 0 || $t983 + 4 > $__astroPHP_N) __oob($t983);
$__astroPHP_M[$t983] = chr($t984 & 255); $__astroPHP_M[$t983 + 1] = chr(($t984 >> 8) & 255); $__astroPHP_M[$t983 + 2] = chr(($t984 >> 16) & 255); $__astroPHP_M[$t983 + 3] = chr(($t984 >> 24) & 255);
$t985 = $l0 + 8; $t986 = $l9; if ($t985 < 0 || $t985 + 4 > $__astroPHP_N) __oob($t985);
$__astroPHP_M[$t985] = chr($t986 & 255); $__astroPHP_M[$t985 + 1] = chr(($t986 >> 8) & 255); $__astroPHP_M[$t985 + 2] = chr(($t986 >> 16) & 255); $__astroPHP_M[$t985 + 3] = chr(($t986 >> 24) & 255);
$t987 = $l0 + 4; $t988 = $l8; if ($t987 < 0 || $t987 + 4 > $__astroPHP_N) __oob($t987);
$__astroPHP_M[$t987] = chr($t988 & 255); $__astroPHP_M[$t987 + 1] = chr(($t988 >> 8) & 255); $__astroPHP_M[$t987 + 2] = chr(($t988 >> 16) & 255); $__astroPHP_M[$t987 + 3] = chr(($t988 >> 24) & 255);
$t989 = $l0; $t990 = $l7; if ($t989 < 0 || $t989 + 4 > $__astroPHP_N) __oob($t989);
$__astroPHP_M[$t989] = chr($t990 & 255); $__astroPHP_M[$t989 + 1] = chr(($t990 >> 8) & 255); $__astroPHP_M[$t989 + 2] = chr(($t990 >> 16) & 255); $__astroPHP_M[$t989 + 3] = chr(($t990 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
