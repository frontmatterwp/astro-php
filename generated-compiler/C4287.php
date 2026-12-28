<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4287 {
public static function f4287($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C4300::f4300($l0);
$l3 = $t0;
$t1 = $l2 + 11; $t2 = $l3; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l14 = unpack('P', $__astroCompiler_M, $t3)[1];
C3552::f3552($l0, 109);
$t4 = $l0 + 553; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = $l0 + 553; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
C3565::f3565(($l2 + 12) & 0xFFFFFFFF, $l0, 132, 100, ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF), ($l2 + 11) & 0xFFFFFFFF);
$t7 = $l0 + 553; $t8 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l14 = unpack('P', $__astroCompiler_M, $t11)[1];
C3552::f3552($l0, 132);
do {
do {
$t12 = C3601::f3601($l0, 40);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = $l0 + 296; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = C4126::f4126(ord($__astroCompiler_M[$t14]));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
C3646::f3646(($l2 + 80) & 0xFFFFFFFF, $l0);
$t17 = $l2 + 108; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l7 = ord($__astroCompiler_M[$t17]);
C4273::f4273(($l2 + 36) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$l7 = 2;
$t18 = $l2 + 64; $t19 = 2; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
} while (false);
do {
$t20 = (($l7 & 255) !== 2);
if ($t20) { break 1; }
$l8 = __mul32($l6, 88);
$l9 = ($l0 + 320) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l8 === $l4);
if ($t21) { break 2; }
do {
do {
do {
do {
$l10 = ($l5 + $l4) & 0xFFFFFFFF;
$l11 = ($l10 + 8) & 0xFFFFFFFF;
$t22 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 4; } elseif ($t23 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t24 = (($l10 + 20) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (($l10 + 24) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C4301::f4301(unpack('V', $__astroCompiler_M, $t24)[1], unpack('V', $__astroCompiler_M, $t25)[1]);
$l12 = $t26 & 255;
$t27 = C4113::f4113($l12);
$t28 = $t27;
if ($t28) { break 1; }
$l12 = ($l12 + 4294967216) & 0xFFFFFFFF;
$t29 = ($l12 > 7);
if ($t29) { break 2; }
$t30 = ($l12 === 2);
if ($t30) { break 2; }
} while (false);
C4302::f4302(($l2 + 68) & 0xFFFFFFFF, $l11);
$t31 = $l2 + 76; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l12 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 72; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l13 = unpack('V', $__astroCompiler_M, $t32)[1];
C4302::f4302(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t33 = $l2 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 20; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = (($l10 + 12) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = (($l10 + 16) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C4303::f4303($l13, $l12, unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1]);
C3573::f3573($l9, $t37);
C20::f20(($l2 + 12) & 0xFFFFFFFF);
C20::f20(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$t38 = $l11; $t39 = 1; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = (($l10 + 32) & 0xFFFFFFFF); $t41 = 4294967295; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
break 2;
} while (false);
C4302::f4302(($l2 + 68) & 0xFFFFFFFF, $l11);
$t42 = $l2 + 76; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l11 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l2 + 72; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l12 = unpack('V', $__astroCompiler_M, $t43)[1];
C4302::f4302(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t44 = $l2 + 16; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l2 + 20; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = (($l10 + 12) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = (($l10 + 16) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = C4304::f4304($l12, $l11, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1], unpack('V', $__astroCompiler_M, $t46)[1], unpack('V', $__astroCompiler_M, $t47)[1]);
C3573::f3573($l9, $t48);
C20::f20(($l2 + 12) & 0xFFFFFFFF);
C20::f20(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11753::f11753(1113514, 40, 1115572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4031::f4031($l0);
$t49 = $l0 + 548; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l8 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l0 + 544; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = C4297::f4297(($l2 + 36) & 0xFFFFFFFF, $l11);
$l9 = $t51;
do {
do {
do {
$t52 = $l11 + 8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l10 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l10 + 16; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l4 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = ($l4 < 76);
if ($t54) { break 1; }
$l4 = (($l4 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t55 = $l10; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = ($l4 < (unpack('V', $__astroCompiler_M, $t55)[1]));
if ($t56) { break 1; }
$t57 = $l10 + 16; $t58 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 2;
} while (false);
$t59 = C7214::f7214($l11, 4, 76);
$l4 = $t59;
$t60 = ($l4 === 0);
if ($t60) { break 2; }
} while (false);
$t61 = $l4 + 24; $t62 = $l14; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l4 + 20; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 16; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 12; $t68 = 0; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 8; $t70 = 31; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l4 + 4; $t72 = $l8; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4; $t74 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 80; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$t76 = $l4 + 32; $t77 = unpack('P', $__astroCompiler_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
__st64($__astroCompiler_M, $t76, $t77);
$t78 = $l2 + 88; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l4 + 40; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l2 + 96; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l4 + 48; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l2 + 104; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l4 + 56; $t86 = unpack('V', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 60; $t88 = $l7; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255);
$l10 = ($l2 + 109) & 0xFFFFFFFF;
$t89 = $l10; if ($t89 < 0 || $t89 + 2 > $__astroCompiler_N) __oob($t89);
$t90 = $l4 + 61; $t91 = (ord($__astroCompiler_M[$t89]) | (ord($__astroCompiler_M[$t89 + 1]) << 8)); if ($t90 < 0 || $t90 + 2 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255);
$t92 = $l10 + 2; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = $l4 + 63; $t94 = ord($__astroCompiler_M[$t92]); if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l4 + 72; $t96 = $l3; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l4 + 68; $t98 = 4294967295; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l4 + 64; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
do {
$t101 = $l0 + 553; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$t102 = (__s32((__s8_32(ord($__astroCompiler_M[$t101])))) >= __s32(0));
if ($t102) { break 1; }
C3963::f3963(($l0 + 360) & 0xFFFFFFFF, $l4);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
