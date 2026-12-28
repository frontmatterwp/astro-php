<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11806 {
public static function f11806($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 4; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 8; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
do {
$l6 = (int)(($l2 > $l1));
$t6 = $l6;
if ($t6) { break 1; }
$l7 = (int)(($l3 > $l1));
$t7 = $l7;
if ($t7) { break 2; }
$t8 = ($l2 > $l3);
if ($t8) { break 3; }
$t9 = ($l2 === 0);
if ($t9) { break 5; }
$t10 = ($l2 >= $l1);
if ($t10) { break 5; }
$t11 = (($l0 + $l2) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (__s32((__s8_32(ord($__astroCompiler_M[$t11])))) > __s32(4294967231));
if ($t12) { break 5; }
do {
$l8 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t13 = (($l0 + $l8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = (__s32((__s8_32(ord($__astroCompiler_M[$t13])))) > __s32(4294967231));
if ($t14) { break 1; }
$l3 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t15 = (($l0 + $l3) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l8 = ((__s32((__s8_32(ord($__astroCompiler_M[$t15])))) > __s32(4294967231))) ? $l3 : (($l2 + 4294967293) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = (($l1 > $l3)) ? $l1 : $l3;
$l3 = ($l6) ? $l2 : $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t16 = ($l3 === $l2);
if ($t16) { break 1; }
$t17 = (($l0 + $l2) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroCompiler_M[$t17])))) <= __s32(4294967231));
if ($t18) { break 2; }
break 7;
} while (false);
C11779::f11779($l3, $l1, 1259028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l2 < $l1);
if ($t19) { continue 1; }
break;
}
$l2 = $l7;
break 4;
} while (false);
$l9 = 13 << (32 & 63);
$t20 = $l5 + 32; $t21 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l5 + 24; $t23 = $l9 | $l5; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
C11769::f11769(1049458, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 13 << (32 & 63);
$t24 = $l5 + 32; $t25 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l5 + 24; $t27 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
C11769::f11769(1049519, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 13 << (32 & 63);
$t28 = $l5 + 32; $t29 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l5 + 24; $t31 = $l9 | $l5; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
C11769::f11769(1049087, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l5 + 12; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l5 + 16; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
do {
$t36 = ($l8 > $l2);
if ($t36) { break 1; }
$t37 = ($l2 > $l1);
if ($t37) { break 1; }
do {
$t38 = ($l8 === $l1);
if ($t38) { break 1; }
do {
$t39 = ($l8 === 0);
if ($t39) { break 1; }
$t40 = (($l0 + $l8) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = (__s32((__s8_32(ord($__astroCompiler_M[$t40])))) <= __s32(4294967231));
if ($t41) { break 3; }
} while (false);
$t42 = ($l2 === $l1);
if ($t42) { break 1; }
$t43 = (($l0 + $l2) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = (__s32((__s8_32(ord($__astroCompiler_M[$t43])))) <= __s32(4294967231));
if ($t44) { break 2; }
} while (false);
$t45 = ($l8 === $l2);
if ($t45) { break 3; }
do {
do {
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t46 = $l2; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$l3 = __s8_32(ord($__astroCompiler_M[$t46]));
$t47 = (__s32($l3) <= __s32(4294967295));
if ($t47) { break 1; }
$l3 = $l3 & 255;
break 2;
} while (false);
$t48 = $l2 + 1; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l1 = (ord($__astroCompiler_M[$t48])) & 63;
$l0 = $l3 & 31;
do {
$t49 = ($l3 > 4294967263);
if ($t49) { break 1; }
$l3 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l1;
break 2;
} while (false);
$t50 = $l2 + 2; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t50])) & 63);
do {
$t51 = ($l3 >= 4294967280);
if ($t51) { break 1; }
$l3 = $l1 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t52 = $l2 + 3; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$l3 = ((($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t52])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t53 = $l5 + 20; $t54 = $l3; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l5 + 40; $t56 = (444 << (32 & 63)) | ((($l5 + 12) & 0xFFFFFFFF)); if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l5 + 32; $t58 = (445 << (32 & 63)) | ((($l5 + 20) & 0xFFFFFFFF)); if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l5 + 24; $t60 = (13 << (32 & 63)) | $l5; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
C11769::f11769(1078103, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11805::f11805($l0, $l1, $l8, $l2, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = ($l3 === 0);
if ($t61) { break 3; }
$t62 = ($l3 >= $l1);
if ($t62) { break 3; }
$t63 = (($l0 + $l3) & 0xFFFFFFFF); if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = (__s32((__s8_32(ord($__astroCompiler_M[$t63])))) > __s32(4294967231));
if ($t64) { break 3; }
do {
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t65 = (($l0 + $l8) & 0xFFFFFFFF); if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$t66 = (__s32((__s8_32(ord($__astroCompiler_M[$t65])))) > __s32(4294967231));
if ($t66) { break 1; }
$l2 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t67 = (($l0 + $l2) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$l8 = ((__s32((__s8_32(ord($__astroCompiler_M[$t67])))) > __s32(4294967231))) ? $l2 : (($l3 + 4294967293) & 0xFFFFFFFF);
} while (false);
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = (($l1 > $l2)) ? $l1 : $l2;
$l2 = ($l7) ? $l3 : $l1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t68 = ($l2 === $l3);
if ($t68) { break 1; }
$t69 = (($l0 + $l3) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = (__s32((__s8_32(ord($__astroCompiler_M[$t69])))) <= __s32(4294967231));
if ($t70) { break 2; }
break 4;
} while (false);
C11779::f11779($l2, $l1, 1259028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t71 = ($l3 < $l1);
if ($t71) { continue 1; }
break;
}
$l3 = $l6;
} while (false);
$t72 = $l5 + 12; $t73 = $l8; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 16; $t75 = $l3; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = ($l8 > $l3);
if ($t76) { break 2; }
$t77 = ($l3 > $l1);
if ($t77) { break 2; }
do {
$t78 = ($l8 === $l1);
if ($t78) { break 1; }
do {
$t79 = ($l8 === 0);
if ($t79) { break 1; }
$t80 = (($l0 + $l8) & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = (__s32((__s8_32(ord($__astroCompiler_M[$t80])))) <= __s32(4294967231));
if ($t81) { break 4; }
} while (false);
$t82 = ($l3 === $l1);
if ($t82) { break 1; }
$t83 = (($l0 + $l3) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 1 > $__astroCompiler_N) __oob($t83);
$t84 = (__s32((__s8_32(ord($__astroCompiler_M[$t83])))) <= __s32(4294967231));
if ($t84) { break 3; }
} while (false);
$t85 = ($l8 === $l3);
if ($t85) { break 1; }
do {
do {
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t86 = $l2; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l3 = __s8_32(ord($__astroCompiler_M[$t86]));
$t87 = (__s32($l3) <= __s32(4294967295));
if ($t87) { break 1; }
$l3 = $l3 & 255;
break 2;
} while (false);
$t88 = $l2 + 1; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$l1 = (ord($__astroCompiler_M[$t88])) & 63;
$l0 = $l3 & 31;
do {
$t89 = ($l3 > 4294967263);
if ($t89) { break 1; }
$l3 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l1;
break 2;
} while (false);
$t90 = $l2 + 2; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t90])) & 63);
do {
$t91 = ($l3 >= 4294967280);
if ($t91) { break 1; }
$l3 = $l1 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t92 = $l2 + 3; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$l3 = ((($l1 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t92])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$t93 = $l5 + 20; $t94 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l5 + 40; $t96 = (444 << (32 & 63)) | ((($l5 + 12) & 0xFFFFFFFF)); if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l5 + 32; $t98 = (445 << (32 & 63)) | ((($l5 + 20) & 0xFFFFFFFF)); if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l5 + 24; $t100 = (13 << (32 & 63)) | ((($l5 + 4) & 0xFFFFFFFF)); if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
C11769::f11769(1078185, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809($l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11805::f11805($l0, $l1, $l8, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 13 << (32 & 63);
$t101 = $l5 + 32; $t102 = $l9 | ((($l5 + 8) & 0xFFFFFFFF)); if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l5 + 24; $t104 = $l9 | ((($l5 + 4) & 0xFFFFFFFF)); if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
C11769::f11769(1049519, ($l5 + 24) & 0xFFFFFFFF, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
