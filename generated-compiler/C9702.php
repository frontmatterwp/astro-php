<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9702 {
public static function f9702($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroCompiler_G0 - 592) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 40; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 440; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 436; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 432; $t9 = ($l6 + 40) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C9703::f9703(($l6 + 248) & 0xFFFFFFFF, $l4, 6, 0, ($l6 + 432) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t10 = $l6 + 248; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$t11 = (((ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8))) !== 65534);
if ($t11) { break 1; }
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
C11460::f11460(($l6 + 432) & 0xFFFFFFFF, $l4);
$t14 = $l6 + 432; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 4294967295);
if ($t15) { break 2; }
break 6;
} while (false);
__copy($__astroCompiler_M, ($l6 + 44) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 136);
C11460::f11460(($l6 + 216) & 0xFFFFFFFF, $l4);
$t16 = $l6 + 216; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 4294967295);
if ($t17) { break 3; }
$t18 = $l6 + 220; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (unpack('V', $__astroCompiler_M, $t18)[1]); if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$l5 = (($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9;
$t20 = ($l5 === 13);
if ($t20) { break 3; }
$t21 = ($l5 !== 25);
if ($t21) { break 2; }
$t22 = $l6 + 568; $t23 = ($l6 + 40) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
__copy($__astroCompiler_M, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 136);
$t24 = $l6 + 572; $t25 = ($l6 + 36) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C9704::f9704(($l6 + 180) & 0xFFFFFFFF, $l4, ($l6 + 432) & 0xFFFFFFFF);
$t26 = $l6 + 180; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
break 4;
} while (false);
$t27 = $l6 + 436; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = (unpack('V', $__astroCompiler_M, $t27)[1]); if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$l3 = (($l3 > 1)) ? (($l3 + 4294967294) & 0xFFFFFFFF) : 9;
$t29 = ($l3 === 13);
if ($t29) { break 4; }
$t30 = ($l3 === 25);
if ($t30) { break 4; }
C11753::f11753(1204335, 40, 1205088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1205072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = ((((unpack('V', $__astroCompiler_M, $t31)[1]) - (unpack('V', $__astroCompiler_M, $t32)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l6 + 40; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l8 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l8 + 48; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l9 = unpack('V', $__astroCompiler_M, $t36)[1];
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
$t37 = $l6 + 44; if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$l3 = __s16_32(ord($__astroCompiler_M[$t37]) | (ord($__astroCompiler_M[$t37 + 1]) << 8));
$l3 = (((__s32($l3) > __s32(360))) ? (($l3 + 4294966935) & 0xFFFFFFFF) : 18) & 65535;
$t38 = ($l3 + 4294967285) & 0xFFFFFFFF;
if ($t38 === 0) { break 2; } elseif ($t38 === 1) { break 3; } elseif ($t38 === 2) { break 6; } elseif ($t38 === 3) { break 8; } elseif ($t38 === 4) { break 7; } elseif ($t38 === 5) { break 8; } elseif ($t38 === 6) { break 8; } elseif ($t38 === 7) { break 8; } elseif ($t38 === 8) { break 8; } elseif ($t38 === 9) { break 8; } elseif ($t38 === 10) { break 8; } elseif ($t38 === 11) { break 4; } elseif ($t38 === 12) { break 5; } else { break 1; }
} while (false);
$t39 = ($l3 !== 5);
if ($t39) { break 7; }
$t40 = $l6 + 60; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$l11 = unpack('P', $__astroCompiler_M, $t40)[1];
$t41 = $l5 + 12; $t42 = 5; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$t43 = $l6 + 260; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l6 + 444; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l6 + 252; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l6 + 436; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l6 + 464; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 460; $t52 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l6 + 456; $t54 = $l9; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l6 + 448; $t56 = $l11; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l6 + 432; $t58 = 2147483663; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l5 + 8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
C9705::f9705(unpack('V', $__astroCompiler_M, $t59)[1], ($l6 + 432) & 0xFFFFFFFF);
break 9;
} while (false);
$t60 = $l6 + 100; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l1 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l6 + 96; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l3 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = $l5 + 12; $t63 = 3; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l6 + 296; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l6 + 428; $t66 = unpack('V', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l6 + 288; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l6 + 420; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l6 + 268; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l6 + 400; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l6 + 276; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l6 + 408; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l6 + 284; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l6 + 416; $t78 = unpack('V', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l6 + 252; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l6 + 384; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l6 + 260; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l6 + 392; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$t85 = $l5 + 8; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l5 = unpack('V', $__astroCompiler_M, $t85)[1];
C9217::f9217(($l6 + 8) & 0xFFFFFFFF, $l3, $l1);
$t86 = $l6 + 8; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$l11 = unpack('P', $__astroCompiler_M, $t86)[1];
__copy($__astroCompiler_M, (($l6 + 432) & 0xFFFFFFFF) | 4, ($l6 + 384) & 0xFFFFFFFF, 48);
$t87 = $l6 + 500; $t88 = $l2; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l6 + 496; $t90 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l6 + 492; $t92 = $l9; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l6 + 484; $t94 = $l11; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l6 + 432; $t96 = 2147483649; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
C9705::f9705($l5, ($l6 + 432) & 0xFFFFFFFF);
break 8;
} while (false);
$t97 = $l5 + 12; $t98 = 4; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
$t99 = $l5 + 8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l1 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l6 + 52; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l5 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l6 + 48; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l3 = unpack('V', $__astroCompiler_M, $t101)[1];
do {
do {
$t102 = $l6 + 56; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l8 = unpack('V', $__astroCompiler_M, $t102)[1];
$t103 = $l8;
if ($t103) { break 1; }
$l8 = 0;
break 2;
} while (false);
$t104 = $l6 + 60; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
C9217::f9217(($l6 + 24) & 0xFFFFFFFF, $l8, unpack('V', $__astroCompiler_M, $t104)[1]);
$t105 = $l6 + 28; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l10 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l6 + 24; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l8 = unpack('V', $__astroCompiler_M, $t106)[1];
} while (false);
C9217::f9217(($l6 + 16) & 0xFFFFFFFF, $l3, $l5);
$t107 = $l6 + 460; $t108 = $l2; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255); $__astroCompiler_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroCompiler_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroCompiler_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l6 + 456; $t110 = $l7; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l6 + 452; $t112 = $l9; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$__astroCompiler_M[$t111] = chr($t112 & 255); $__astroCompiler_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroCompiler_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroCompiler_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l6 + 448; $t114 = $l10; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l6 + 444; $t116 = $l8; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l6 + 432; $t118 = 2147483658; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l6 + 16; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l6 + 436; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
C9705::f9705($l1, ($l6 + 432) & 0xFFFFFFFF);
break 7;
} while (false);
$t122 = $l6 + 60; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$l11 = unpack('P', $__astroCompiler_M, $t122)[1];
$t123 = $l6 + 260; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$t124 = $l6 + 444; $t125 = unpack('V', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l6 + 252; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$t127 = $l6 + 436; $t128 = unpack('P', $__astroCompiler_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = $l6 + 476; $t130 = $l2; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l6 + 472; $t132 = $l7; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l6 + 468; $t134 = $l9; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l6 + 460; $t136 = $l11; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l6 + 448; $t138 = 4294967295; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l6 + 432; $t140 = 2147483673; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l5 + 8; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
C9705::f9705(unpack('V', $__astroCompiler_M, $t141)[1], ($l6 + 432) & 0xFFFFFFFF);
break 6;
} while (false);
$t142 = $l5 + 12; $t143 = 5; if ($t142 < 0 || $t142 + 1 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255);
$t144 = $l6 + 408; $t145 = $l8; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255); $__astroCompiler_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroCompiler_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroCompiler_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l6 + 420; $t147 = 0; if ($t146 < 0 || $t146 + 2 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255);
$t148 = $l6 + 400; $t149 = 4; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l6 + 392; $t151 = 0; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l6 + 384; $t153 = 17179869184; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l5 + 4; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l6 + 412; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
__copy($__astroCompiler_M, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 136);
$t157 = C9701::f9701(($l6 + 384) & 0xFFFFFFFF, ($l6 + 432) & 0xFFFFFFFF, $l1);
$l1 = $t157;
C9194::f9194(($l6 + 384) & 0xFFFFFFFF);
$t158 = $l1;
if ($t158) { break 4; }
break 5;
} while (false);
C9496::f9496(($l6 + 44) & 0xFFFFFFFF);
break 4;
} while (false);
$t159 = $l5 + 12; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$t160 = $l5 + 12; $t161 = (((ord($__astroCompiler_M[$t159])) > 2)) ? 5 : 2; if ($t160 < 0 || $t160 + 1 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255);
$t162 = $l6 + 408; $t163 = $l8; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$__astroCompiler_M[$t162] = chr($t163 & 255); $__astroCompiler_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroCompiler_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroCompiler_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l6 + 420; $t165 = 0; if ($t164 < 0 || $t164 + 2 > $__astroCompiler_N) __oob($t164);
$__astroCompiler_M[$t164] = chr($t165 & 255); $__astroCompiler_M[$t164 + 1] = chr(($t165 >> 8) & 255);
$t166 = $l6 + 400; $t167 = 4; if ($t166 < 0 || $t166 + 8 > $__astroCompiler_N) __oob($t166);
__st64($__astroCompiler_M, $t166, $t167);
$t168 = $l6 + 392; $t169 = 0; if ($t168 < 0 || $t168 + 8 > $__astroCompiler_N) __oob($t168);
__st64($__astroCompiler_M, $t168, $t169);
$t170 = $l6 + 384; $t171 = 17179869184; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l5 + 4; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
$t173 = $l6 + 412; $t174 = unpack('P', $__astroCompiler_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
__st64($__astroCompiler_M, $t173, $t174);
__copy($__astroCompiler_M, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 136);
$t175 = C9701::f9701(($l6 + 384) & 0xFFFFFFFF, ($l6 + 432) & 0xFFFFFFFF, $l1);
$l1 = $t175;
C9194::f9194(($l6 + 384) & 0xFFFFFFFF);
$t176 = ($l1 === 0);
if ($t176) { break 3; }
break 2;
} while (false);
C9496::f9496(($l6 + 44) & 0xFFFFFFFF);
} while (false);
C7511::f7511($l6, $l4);
$t177 = $l6 + 184; $t178 = 15; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$__astroCompiler_M[$t177] = chr($t178 & 255); $__astroCompiler_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroCompiler_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroCompiler_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l6; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
$t180 = $l6 + 208; $t181 = unpack('P', $__astroCompiler_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
__st64($__astroCompiler_M, $t180, $t181);
$l1 = 4294967295;
break 2;
} while (false);
$l1 = 4294967294;
} while (false);
$t182 = $l6 + 180; $t183 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
} while (false);
C7422::f7422(($l6 + 216) & 0xFFFFFFFF);
do {
$t184 = ($l1 === 4294967294);
if ($t184) { break 1; }
$t185 = $l4; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l1 = unpack('V', $__astroCompiler_M, $t185)[1];
$t186 = $l1 + 12; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l5 = unpack('V', $__astroCompiler_M, $t186)[1];
$t187 = $l6 + 36; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = (unpack('V', $__astroCompiler_M, $t187)[1]); if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$l4 = unpack('V', $__astroCompiler_M, $t188)[1];
$t189 = $l1 + 20; if ($t189 < 0 || $t189 + 4 > $__astroCompiler_N) __oob($t189);
$l1 = unpack('V', $__astroCompiler_M, $t189)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 180) & 0xFFFFFFFF, 36);
$t190 = $l0 + 40; $t191 = ($l1 - $l4) & 0xFFFFFFFF; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l0 + 36; $t193 = ($l5 + $l4) & 0xFFFFFFFF; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
break 3;
} while (false);
$t194 = $l0; $t195 = 4294967294; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
break 2;
} while (false);
C7422::f7422(($l6 + 432) & 0xFFFFFFFF);
$t196 = $l4; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$t197 = (unpack('V', $__astroCompiler_M, $t196)[1]) + 12; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$l3 = unpack('V', $__astroCompiler_M, $t197)[1];
$t198 = $l1; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$l4 = unpack('V', $__astroCompiler_M, $t198)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 252) & 0xFFFFFFFF, 36);
$t199 = $l0 + 40; $t200 = ($l5 - $l4) & 0xFFFFFFFF; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255); $__astroCompiler_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroCompiler_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroCompiler_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l0 + 36; $t202 = ($l3 + $l4) & 0xFFFFFFFF; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 592) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
