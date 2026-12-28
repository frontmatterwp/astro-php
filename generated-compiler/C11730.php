<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11730 {
public static function f11730($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
do {
$t0 = (__s32($l2) < __s32(0));
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = $l2;
if ($t1) { break 1; }
$l5 = 0;
$l6 = 1;
break 2;
} while (false);
C73::f73();
$l4 = 1;
$t2 = C69::f69($l2, 1);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 4; }
$l7 = $l6;
$l5 = 0;
$l8 = $l2;
$l4 = $l1;
do {
$t4 = ($l2 < 16);
if ($t4) { break 1; }
$l5 = $l2 & 2147483632;
$l9 = 0;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l6 + $l9) & 0xFFFFFFFF;
do {
$l4 = ($l1 + $l9) & 0xFFFFFFFF;
$t5 = (($l4 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l10 = __s8_32(ord($__astroCompiler_M[$t5]));
$t6 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l11 = __s8_32(ord($__astroCompiler_M[$t6]));
$t7 = (($l4 + 2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l12 = __s8_32(ord($__astroCompiler_M[$t7]));
$t8 = (($l4 + 3) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l13 = __s8_32(ord($__astroCompiler_M[$t8]));
$t9 = (($l4 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l14 = __s8_32(ord($__astroCompiler_M[$t9]));
$t10 = (($l4 + 5) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l15 = __s8_32(ord($__astroCompiler_M[$t10]));
$t11 = (($l4 + 6) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l16 = __s8_32(ord($__astroCompiler_M[$t11]));
$t12 = (($l4 + 7) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l17 = __s8_32(ord($__astroCompiler_M[$t12]));
$t13 = (($l4 + 8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l18 = __s8_32(ord($__astroCompiler_M[$t13]));
$t14 = (($l4 + 9) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l19 = __s8_32(ord($__astroCompiler_M[$t14]));
$t15 = (($l4 + 10) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l20 = __s8_32(ord($__astroCompiler_M[$t15]));
$t16 = (($l4 + 11) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l21 = __s8_32(ord($__astroCompiler_M[$t16]));
$t17 = (($l4 + 12) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l22 = __s8_32(ord($__astroCompiler_M[$t17]));
$t18 = (($l4 + 13) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l23 = __s8_32(ord($__astroCompiler_M[$t18]));
$t19 = (($l4 + 14) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l24 = __s8_32(ord($__astroCompiler_M[$t19]));
$t20 = (($l4 + 15) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l25 = __s8_32(ord($__astroCompiler_M[$t20]));
$t21 = ((((((((((((((((((((((((((((((((((($l10 ^ 4294967295) & 128) >> (7 & 31)) + ((($l11 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l12 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l13 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l14 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l15 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l16 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l17 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l18 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l19 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l20 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l21 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l22 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l23 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l24 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l25 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) & 255) === 16);
if ($t21) { break 1; }
$l5 = $l9;
break 3;
} while (false);
$t22 = (($l7 + 15) & 0xFFFFFFFF); $t23 = (((((($l25 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l25; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = (($l7 + 14) & 0xFFFFFFFF); $t25 = (((((($l24 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l24; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255);
$t26 = (($l7 + 13) & 0xFFFFFFFF); $t27 = (((((($l23 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l23; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = (($l7 + 12) & 0xFFFFFFFF); $t29 = (((((($l22 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l22; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = (($l7 + 11) & 0xFFFFFFFF); $t31 = (((((($l21 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l21; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = (($l7 + 10) & 0xFFFFFFFF); $t33 = (((((($l20 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l20; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = (($l7 + 9) & 0xFFFFFFFF); $t35 = (((((($l19 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l19; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = (($l7 + 8) & 0xFFFFFFFF); $t37 = (((((($l18 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l18; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = (($l7 + 7) & 0xFFFFFFFF); $t39 = (((((($l17 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l17; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = (($l7 + 6) & 0xFFFFFFFF); $t41 = (((((($l16 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l16; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = (($l7 + 5) & 0xFFFFFFFF); $t43 = (((((($l15 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l15; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = (($l7 + 4) & 0xFFFFFFFF); $t45 = (((((($l14 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l14; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = (($l7 + 3) & 0xFFFFFFFF); $t47 = (((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l13; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = (($l7 + 2) & 0xFFFFFFFF); $t49 = (((((($l12 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l12; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = (($l7 + 1) & 0xFFFFFFFF); $t51 = (((((($l10 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l10; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l7; $t53 = (((((($l11 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l11; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967280) & 0xFFFFFFFF;
$t54 = ($l8 > 15);
if ($t54) { continue 1; }
break;
}
$t55 = ($l2 === $l9);
if ($t55) { break 2; }
$l4 = ($l1 + $l9) & 0xFFFFFFFF;
$l7 = ($l6 + $l9) & 0xFFFFFFFF;
} while (false);
$l10 = (0 - $l5) & 0xFFFFFFFF;
$l5 = ($l8 + $l5) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t56 = $l4; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$l9 = __s8_32(ord($__astroCompiler_M[$t56]));
$t57 = (__s32($l9) < __s32(0));
if ($t57) { break 3; }
$t58 = $l7; $t59 = (((((($l9 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l9; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t60 = $l8;
if ($t60) { continue 1; }
break;
}
} while (false);
$t61 = $l3 + 16; $t62 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 12; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l3 + 8; $t66 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 2;
} while (false);
$t67 = $l3 + 12; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 8; $t70 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l11 = 0;
$l7 = (0 - $l10) & 0xFFFFFFFF;
$t71 = $l3 + 16; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = ($l8 === 0);
if ($t73) { break 1; }
$l12 = ($l4 + $l8) & 0xFFFFFFFF;
$l16 = (0 - $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t74 = $l4; if ($t74 < 0 || $t74 + 1 > $__astroCompiler_N) __oob($t74);
$l8 = __s8_32(ord($__astroCompiler_M[$t74]));
$t75 = (__s32($l8) > __s32(4294967295));
if ($t75) { break 1; }
$t76 = $l4 + 1; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$l9 = (ord($__astroCompiler_M[$t76])) & 63;
$l10 = $l8 & 31;
do {
do {
$t77 = ($l8 > 4294967263);
if ($t77) { break 1; }
$l8 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | $l9;
$l9 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t78 = $l4 + 2; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$l9 = (($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t78])) & 63);
do {
$t79 = ($l8 >= 4294967280);
if ($t79) { break 1; }
$l8 = $l9 | (($l10 << (12 & 31)) & 0xFFFFFFFF);
$l9 = ($l4 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$t80 = $l4 + 3; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$l8 = ((($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t80])) & 63)) | ((($l10 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l9 = ($l4 + 4) & 0xFFFFFFFF;
} while (false);
$l4 = ((($l11 - $l4) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF;
do {
$t81 = ($l8 === 931);
if ($t81) { break 1; }
$l11 = $l4;
$l4 = $l9;
break 3;
} while (false);
$t82 = C11731::f11731($l1, $l2, ($l16 + $l11) & 0xFFFFFFFF);
$l8 = $t82;
do {
$t83 = $l3 + 8; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = ((((unpack('V', $__astroCompiler_M, $t83)[1]) - $l7) & 0xFFFFFFFF) > 1);
if ($t84) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, 2);
} while (false);
$t85 = $l3 + 12; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l6 = unpack('V', $__astroCompiler_M, $t85)[1];
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
$t86 = $l10 + 1; $t87 = $l8 & 131; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255);
$t88 = $l10; $t89 = 207; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t90 = $l3 + 16; $t91 = $l7; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$l11 = $l4;
$l4 = $l9;
break 3;
} while (false);
$l8 = $l8 & 255;
$t92 = ($l11 - $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = ($t92 + $l4) & 0xFFFFFFFF;
$l4 = $l4;
} while (false);
C11823::f11823(($l3 + 20) & 0xFFFFFFFF, $l8);
do {
do {
$t93 = $l3 + 24; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l8 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l8;
if ($t94) { break 1; }
do {
do {
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l8 = unpack('V', $__astroCompiler_M, $t95)[1];
$l13 = (int)(($l8 < 128));
$t96 = ($l13 === 0);
if ($t96) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t97 = ($l8 >= 2048);
if ($t97) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t98 = $l3 + 8; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = ($l9 <= (((unpack('V', $__astroCompiler_M, $t98)[1]) - $l7) & 0xFFFFFFFF));
if ($t99) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
$t100 = $l3 + 12; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l6 = unpack('V', $__astroCompiler_M, $t100)[1];
} while (false);
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t101 = $l13;
if ($t101) { break 1; }
$l13 = ($l8 & 63) | 4294967168;
$l14 = $l8 >> (6 & 31);
$t102 = ($l8 >= 2048);
if ($t102) { break 2; }
$t103 = $l10 + 1; $t104 = $l13; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = $l10; $t106 = $l14 | 192; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
break 4;
} while (false);
$t107 = $l10; $t108 = $l8; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
break 3;
} while (false);
$l15 = $l8 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t109 = ($l8 > 65535);
if ($t109) { break 1; }
$t110 = $l10 + 2; $t111 = $l13; if ($t110 < 0 || $t110 + 1 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255);
$t112 = $l10 + 1; $t113 = $l14; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255);
$t114 = $l10; $t115 = $l15 | 224; if ($t114 < 0 || $t114 + 1 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255);
break 3;
} while (false);
$t116 = $l10 + 3; $t117 = $l13; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255);
$t118 = $l10 + 2; $t119 = $l14; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255);
$t120 = $l10 + 1; $t121 = ($l15 & 63) | 4294967168; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255);
$t122 = $l10; $t123 = ($l8 >> (18 & 31)) | 4294967280; if ($t122 < 0 || $t122 + 1 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255);
break 2;
} while (false);
$t124 = $l3 + 20; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l9 = unpack('V', $__astroCompiler_M, $t124)[1];
do {
do {
do {
do {
do {
$t125 = $l3 + 28; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l10 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = $l10;
if ($t126) { break 1; }
do {
do {
$l13 = (int)(($l9 < 128));
$t127 = ($l13 === 0);
if ($t127) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t128 = ($l9 >= 2048);
if ($t128) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l9 < 65536)) ? 3 : 4;
} while (false);
do {
$t129 = $l3 + 8; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$t130 = ($l10 <= (((unpack('V', $__astroCompiler_M, $t129)[1]) - $l7) & 0xFFFFFFFF));
if ($t130) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l10);
$t131 = $l3 + 12; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l6 = unpack('V', $__astroCompiler_M, $t131)[1];
} while (false);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t132 = $l13;
if ($t132) { break 2; }
$l13 = ($l9 & 63) | 4294967168;
$l14 = $l9 >> (6 & 31);
do {
$t133 = ($l9 >= 2048);
if ($t133) { break 1; }
$t134 = $l6 + 1; $t135 = $l13; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255);
$t136 = $l6; $t137 = $l14 | 192; if ($t136 < 0 || $t136 + 1 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255);
break 6;
} while (false);
$l15 = $l9 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t138 = ($l9 > 65535);
if ($t138) { break 1; }
$t139 = $l6 + 2; $t140 = $l13; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255);
$t141 = $l6 + 1; $t142 = $l14; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
$t143 = $l6; $t144 = $l15 | 224; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
break 6;
} while (false);
$t145 = $l6 + 3; $t146 = $l13; if ($t145 < 0 || $t145 + 1 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255);
$t147 = $l6 + 2; $t148 = $l14; if ($t147 < 0 || $t147 + 1 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255);
$t149 = $l6 + 1; $t150 = ($l15 & 63) | 4294967168; if ($t149 < 0 || $t149 + 1 > $__astroCompiler_N) __oob($t149);
$__astroCompiler_M[$t149] = chr($t150 & 255);
$t151 = $l6; $t152 = ($l9 >> (18 & 31)) | 4294967280; if ($t151 < 0 || $t151 + 1 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255);
break 5;
} while (false);
do {
do {
$l14 = (int)(($l9 < 128));
$t153 = ($l14 === 0);
if ($t153) { break 1; }
$l13 = 1;
break 2;
} while (false);
do {
$t154 = ($l9 >= 2048);
if ($t154) { break 1; }
$l13 = 2;
break 2;
} while (false);
$l13 = (($l9 < 65536)) ? 3 : 4;
} while (false);
do {
$t155 = $l3 + 8; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = ($l13 <= (((unpack('V', $__astroCompiler_M, $t155)[1]) - $l7) & 0xFFFFFFFF));
if ($t156) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l13);
$t157 = $l3 + 12; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
$l6 = unpack('V', $__astroCompiler_M, $t157)[1];
} while (false);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t158 = $l14;
if ($t158) { break 2; }
$l14 = ($l9 & 63) | 4294967168;
$l15 = $l9 >> (6 & 31);
do {
$t159 = ($l9 >= 2048);
if ($t159) { break 1; }
$t160 = $l6 + 1; $t161 = $l14; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
$t162 = $l6; $t163 = $l15 | 192; if ($t162 < 0 || $t162 + 1 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255);
break 4;
} while (false);
$l17 = $l9 >> (12 & 31);
$l15 = ($l15 & 63) | 4294967168;
do {
$t164 = ($l9 > 65535);
if ($t164) { break 1; }
$t165 = $l6 + 2; $t166 = $l14; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
$t167 = $l6 + 1; $t168 = $l15; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255);
$t169 = $l6; $t170 = $l17 | 224; if ($t169 < 0 || $t169 + 1 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255);
break 4;
} while (false);
$t171 = $l6 + 3; $t172 = $l14; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255);
$t173 = $l6 + 2; $t174 = $l15; if ($t173 < 0 || $t173 + 1 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255);
$t175 = $l6 + 1; $t176 = ($l17 & 63) | 4294967168; if ($t175 < 0 || $t175 + 1 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255);
$t177 = $l6; $t178 = ($l9 >> (18 & 31)) | 4294967280; if ($t177 < 0 || $t177 + 1 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255);
break 3;
} while (false);
$t179 = $l6; $t180 = $l9; if ($t179 < 0 || $t179 + 1 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255);
break 3;
} while (false);
$t181 = $l6; $t182 = $l9; if ($t181 < 0 || $t181 + 1 > $__astroCompiler_N) __oob($t181);
$__astroCompiler_M[$t181] = chr($t182 & 255);
} while (false);
$l7 = ($l13 + $l7) & 0xFFFFFFFF;
$t183 = $l3 + 16; $t184 = $l7; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
do {
do {
$l14 = (int)(($l8 < 128));
$t185 = ($l14 === 0);
if ($t185) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t186 = ($l8 >= 2048);
if ($t186) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t187 = $l3 + 8; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = ($l9 <= (((unpack('V', $__astroCompiler_M, $t187)[1]) - $l7) & 0xFFFFFFFF));
if ($t188) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
} while (false);
$t189 = $l3 + 12; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l6 = unpack('V', $__astroCompiler_M, $t189)[1];
$l13 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t190 = $l14;
if ($t190) { break 1; }
$l14 = ($l8 & 63) | 4294967168;
$l15 = $l8 >> (6 & 31);
do {
$t191 = ($l8 >= 2048);
if ($t191) { break 1; }
$t192 = $l13 + 1; $t193 = $l14; if ($t192 < 0 || $t192 + 1 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255);
$t194 = $l13; $t195 = $l15 | 192; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255);
break 3;
} while (false);
$l17 = $l8 >> (12 & 31);
$l15 = ($l15 & 63) | 4294967168;
do {
$t196 = ($l8 > 65535);
if ($t196) { break 1; }
$t197 = $l13 + 2; $t198 = $l14; if ($t197 < 0 || $t197 + 1 > $__astroCompiler_N) __oob($t197);
$__astroCompiler_M[$t197] = chr($t198 & 255);
$t199 = $l13 + 1; $t200 = $l15; if ($t199 < 0 || $t199 + 1 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255);
$t201 = $l13; $t202 = $l17 | 224; if ($t201 < 0 || $t201 + 1 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255);
break 3;
} while (false);
$t203 = $l13 + 3; $t204 = $l14; if ($t203 < 0 || $t203 + 1 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255);
$t205 = $l13 + 2; $t206 = $l15; if ($t205 < 0 || $t205 + 1 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255);
$t207 = $l13 + 1; $t208 = ($l17 & 63) | 4294967168; if ($t207 < 0 || $t207 + 1 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255);
$t209 = $l13; $t210 = ($l8 >> (18 & 31)) | 4294967280; if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255);
break 2;
} while (false);
$t211 = $l13; $t212 = $l8; if ($t211 < 0 || $t211 + 1 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255);
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t213 = $l3 + 16; $t214 = $l7; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
do {
do {
$l13 = (int)(($l10 < 128));
$t215 = ($l13 === 0);
if ($t215) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t216 = ($l10 >= 2048);
if ($t216) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l10 < 65536)) ? 3 : 4;
} while (false);
do {
$t217 = $l3 + 8; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = ($l8 <= (((unpack('V', $__astroCompiler_M, $t217)[1]) - $l7) & 0xFFFFFFFF));
if ($t218) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l8);
$t219 = $l3 + 12; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$l6 = unpack('V', $__astroCompiler_M, $t219)[1];
} while (false);
$l9 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t220 = $l13;
if ($t220) { break 1; }
$l13 = ($l10 & 63) | 4294967168;
$l14 = $l10 >> (6 & 31);
do {
$t221 = ($l10 >= 2048);
if ($t221) { break 1; }
$t222 = $l9 + 1; $t223 = $l13; if ($t222 < 0 || $t222 + 1 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255);
$t224 = $l9; $t225 = $l14 | 192; if ($t224 < 0 || $t224 + 1 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255);
break 3;
} while (false);
$l15 = $l10 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t226 = ($l10 > 65535);
if ($t226) { break 1; }
$t227 = $l9 + 2; $t228 = $l13; if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255);
$t229 = $l9 + 1; $t230 = $l14; if ($t229 < 0 || $t229 + 1 > $__astroCompiler_N) __oob($t229);
$__astroCompiler_M[$t229] = chr($t230 & 255);
$t231 = $l9; $t232 = $l15 | 224; if ($t231 < 0 || $t231 + 1 > $__astroCompiler_N) __oob($t231);
$__astroCompiler_M[$t231] = chr($t232 & 255);
break 3;
} while (false);
$t233 = $l9 + 3; $t234 = $l13; if ($t233 < 0 || $t233 + 1 > $__astroCompiler_N) __oob($t233);
$__astroCompiler_M[$t233] = chr($t234 & 255);
$t235 = $l9 + 2; $t236 = $l14; if ($t235 < 0 || $t235 + 1 > $__astroCompiler_N) __oob($t235);
$__astroCompiler_M[$t235] = chr($t236 & 255);
$t237 = $l9 + 1; $t238 = ($l15 & 63) | 4294967168; if ($t237 < 0 || $t237 + 1 > $__astroCompiler_N) __oob($t237);
$__astroCompiler_M[$t237] = chr($t238 & 255);
$t239 = $l9; $t240 = ($l10 >> (18 & 31)) | 4294967280; if ($t239 < 0 || $t239 + 1 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255);
break 2;
} while (false);
$t241 = $l9; $t242 = $l10; if ($t241 < 0 || $t241 + 1 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255);
} while (false);
$l7 = ($l8 + $l7) & 0xFFFFFFFF;
$t243 = $l3 + 16; $t244 = $l7; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
break 3;
} while (false);
$l7 = ($l10 + $l7) & 0xFFFFFFFF;
$t245 = $l3 + 16; $t246 = $l7; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
do {
do {
$l13 = (int)(($l8 < 128));
$t247 = ($l13 === 0);
if ($t247) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t248 = ($l8 >= 2048);
if ($t248) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t249 = $l3 + 8; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$t250 = ($l9 <= (((unpack('V', $__astroCompiler_M, $t249)[1]) - $l7) & 0xFFFFFFFF));
if ($t250) { break 1; }
C11726::f11726(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
} while (false);
$t251 = $l3 + 12; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$l6 = unpack('V', $__astroCompiler_M, $t251)[1];
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t252 = $l13;
if ($t252) { break 1; }
$l13 = ($l8 & 63) | 4294967168;
$l14 = $l8 >> (6 & 31);
do {
$t253 = ($l8 >= 2048);
if ($t253) { break 1; }
$t254 = $l10 + 1; $t255 = $l13; if ($t254 < 0 || $t254 + 1 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255);
$t256 = $l10; $t257 = $l14 | 192; if ($t256 < 0 || $t256 + 1 > $__astroCompiler_N) __oob($t256);
$__astroCompiler_M[$t256] = chr($t257 & 255);
break 3;
} while (false);
$l15 = $l8 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t258 = ($l8 > 65535);
if ($t258) { break 1; }
$t259 = $l10 + 2; $t260 = $l13; if ($t259 < 0 || $t259 + 1 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255);
$t261 = $l10 + 1; $t262 = $l14; if ($t261 < 0 || $t261 + 1 > $__astroCompiler_N) __oob($t261);
$__astroCompiler_M[$t261] = chr($t262 & 255);
$t263 = $l10; $t264 = $l15 | 224; if ($t263 < 0 || $t263 + 1 > $__astroCompiler_N) __oob($t263);
$__astroCompiler_M[$t263] = chr($t264 & 255);
break 3;
} while (false);
$t265 = $l10 + 3; $t266 = $l13; if ($t265 < 0 || $t265 + 1 > $__astroCompiler_N) __oob($t265);
$__astroCompiler_M[$t265] = chr($t266 & 255);
$t267 = $l10 + 2; $t268 = $l14; if ($t267 < 0 || $t267 + 1 > $__astroCompiler_N) __oob($t267);
$__astroCompiler_M[$t267] = chr($t268 & 255);
$t269 = $l10 + 1; $t270 = ($l15 & 63) | 4294967168; if ($t269 < 0 || $t269 + 1 > $__astroCompiler_N) __oob($t269);
$__astroCompiler_M[$t269] = chr($t270 & 255);
$t271 = $l10; $t272 = ($l8 >> (18 & 31)) | 4294967280; if ($t271 < 0 || $t271 + 1 > $__astroCompiler_N) __oob($t271);
$__astroCompiler_M[$t271] = chr($t272 & 255);
break 2;
} while (false);
$t273 = $l10; $t274 = $l8; if ($t273 < 0 || $t273 + 1 > $__astroCompiler_N) __oob($t273);
$__astroCompiler_M[$t273] = chr($t274 & 255);
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t275 = $l3 + 16; $t276 = $l7; if ($t275 < 0 || $t275 + 4 > $__astroCompiler_N) __oob($t275);
$__astroCompiler_M[$t275] = chr($t276 & 255); $__astroCompiler_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroCompiler_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroCompiler_M[$t275 + 3] = chr(($t276 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t277 = $l3 + 16; $t278 = $l7; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
} while (false);
$t279 = ($l4 !== $l12);
if ($t279) { continue 1; }
break;
}
} while (false);
$t280 = $l3 + 16; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$t281 = $l0 + 8; $t282 = unpack('V', $__astroCompiler_M, $t280)[1]; if ($t281 < 0 || $t281 + 4 > $__astroCompiler_N) __oob($t281);
$__astroCompiler_M[$t281] = chr($t282 & 255); $__astroCompiler_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroCompiler_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroCompiler_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$t283 = $l3 + 8; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
$t284 = $l0; $t285 = unpack('P', $__astroCompiler_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroCompiler_N) __oob($t284);
__st64($__astroCompiler_M, $t284, $t285);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11727::f11727($l4, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
