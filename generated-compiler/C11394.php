<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11394 {
public static function f11394($l0, $l1) {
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
$l15 = 0;
$l16 = 0;
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__popcnt($l3)) !== 1);
if ($t1) { break 1; }
$l4 = __ctz32($l3);
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t2 = ($l5 < 6);
if ($t2) { break 2; }
} while (false);
$t3 = $l0; $t4 = 4294967294; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
break 2;
} while (false);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
__fill($__astroCompiler_M, ($l2 + 52) & 0xFFFFFFFF, 128, 128);
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l3 === $l5);
if ($t8) { break 2; }
$t9 = (($l6 + $l5) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
C11378::f11378(($l2 + 48) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ord($__astroCompiler_M[$t9]), $l5);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l8 = ord($__astroCompiler_M[$t10]);
$t11 = ($l8 === 255);
if ($t11) { continue 1; }
break;
}
$t12 = $l2 + 49; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l5 = ord($__astroCompiler_M[$t12]);
$t13 = $l0 + 4; $t14 = $l8; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 5; $t16 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
break 2;
} while (false);
$t17 = $l1 + 68; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l9 = ord($__astroCompiler_M[$t17]);
$l10 = 1;
do {
$t18 = $l1 + 69; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ord($__astroCompiler_M[$t18]);
if ($t19) { break 1; }
$l10 = (int)(((__remu(8, ($l7 & 255))) === 0));
} while (false);
do {
do {
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l11 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l11 !== 4294967295);
if ($t21) { break 1; }
$l11 = 128;
break 2;
} while (false);
do {
$t22 = __remu(8, ($l7 & 255));
if ($t22) { break 1; }
$t23 = $l0 + 4; $t24 = 3; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
break 3;
} while (false);
do {
$t25 = ($l11 > 127);
if ($t25) { break 1; }
C11378::f11378(($l2 + 40) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, $l11, 130);
$t26 = $l2 + 40; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l5 = ord($__astroCompiler_M[$t26]);
$t27 = ($l5 === 255);
if ($t27) { break 2; }
$t28 = $l2 + 41; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l3 = ord($__astroCompiler_M[$t28]);
$t29 = $l0 + 4; $t30 = $l5; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 5; $t32 = $l3; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
break 3;
} while (false);
$t33 = $l0 + 4; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
break 2;
} while (false);
$t35 = $l1 + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l5 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l1 + 20; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l8 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t37 = ($l5 === 0);
if ($t37) { break 2; }
$t38 = $l8; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
C11378::f11378(($l2 + 32) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ord($__astroCompiler_M[$t38]), 129);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t39 = $l2 + 32; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l12 = ord($__astroCompiler_M[$t39]);
$t40 = ($l12 === 255);
if ($t40) { continue 1; }
break;
}
$t41 = $l2 + 33; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l5 = ord($__astroCompiler_M[$t41]);
$t42 = $l0 + 4; $t43 = $l12; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 5; $t45 = $l5; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
break 2;
} while (false);
$l13 = 0;
do {
do {
$t46 = $l1 + 36; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l14 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l14;
if ($t47) { break 1; }
break 2;
} while (false);
$t48 = $l1 + 40; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l15 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l15 === 0);
if ($t49) { break 1; }
do {
$t50 = (($l15 | $l14) < 256);
if ($t50) { break 1; }
$t51 = $l0 + 4; $t52 = 4; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
break 3;
} while (false);
$t53 = $l1 + 32; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l13 = unpack('V', $__astroCompiler_M, $t53)[1];
do {
$t54 = C11351::f11351($l7);
$l5 = $t54;
$t55 = __remu(($l15 & 255), $l5);
if ($t55) { break 1; }
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t56 = ($l14 === $l5);
if ($t56) { break 3; }
$t57 = (($l13 + $l5) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
C11378::f11378(($l2 + 24) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ord($__astroCompiler_M[$t57]), 129);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t58 = $l2 + 24; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l8 = ord($__astroCompiler_M[$t58]);
$t59 = ($l8 === 255);
if ($t59) { continue 1; }
break;
}
$t60 = $l2 + 25; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$l5 = ord($__astroCompiler_M[$t60]);
$t61 = $l0 + 4; $t62 = $l8; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$t63 = $l0 + 5; $t64 = $l5; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
break 3;
} while (false);
$t65 = $l0 + 5; $t66 = $l5; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
$t67 = $l0 + 4; $t68 = 5; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255);
break 2;
} while (false);
do {
$t69 = $l1 + 52; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l5 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l1 + 64; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = ($l5 !== (unpack('V', $__astroCompiler_M, $t70)[1]));
if ($t71) { break 1; }
$t72 = $l1 + 60; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l8 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = $l1 + 48; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l8; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l12 = __s8_32(ord($__astroCompiler_M[$t75]));
$t76 = (__s32($l12) > __s32(4294967295));
if ($t76) { break 2; }
$t77 = $l0 + 4; $t78 = 1; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255);
break 8;
} while (false);
$t79 = $l2 + 188; $t80 = 0; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 180; $t82 = 4294967296; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
__st64($__astroCompiler_M, $t81, $t82);
$t83 = ($l3 === 0);
if ($t83) { break 3; }
$l5 = 256 >> ($l4 & 31);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t84 = ($l5 === 0);
if ($t84) { break 2; }
C11382::f11382(($l2 + 180) & 0xFFFFFFFF, $l6, $l3);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11389::f11389(($l2 + 180) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, 128);
C11389::f11389(($l2 + 180) & 0xFFFFFFFF, 1221536, 128);
C3077::f3077(($l2 + 180) & 0xFFFFFFFF, $l11);
C3077::f3077(($l2 + 180) & 0xFFFFFFFF, $l7);
$t85 = (($l9 & 255) === 0);
if ($t85) { break 4; }
break 5;
} while (false);
do {
$t86 = (((($l2 + 52) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF); if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l16 = ord($__astroCompiler_M[$t86]);
$t87 = ($l16 !== 128);
if ($t87) { break 1; }
$t88 = $l0 + 5; $t89 = $l12; if ($t88 < 0 || $t88 + 1 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255);
$t90 = $l0 + 4; $t91 = 7; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255);
break 7;
} while (false);
$t92 = $l1; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
C11378::f11378(($l2 + 16) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ord($__astroCompiler_M[$t92]), $l16);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t93 = $l2 + 16; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$l12 = ord($__astroCompiler_M[$t93]);
$t94 = ($l12 === 255);
if ($t94) { continue 1; }
break;
}
$t95 = $l2 + 17; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l5 = ord($__astroCompiler_M[$t95]);
$t96 = $l0 + 4; $t97 = $l12; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
$t98 = $l0 + 5; $t99 = $l5; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
break 5;
} while (false);
C11819::f11819(1221520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = C11395::f11395(($l2 + 180) & 0xFFFFFFFF, 1221664);
$l5 = $t100;
$t101 = $l5; if ($t101 < 0 || $t101 + 1 > $__astroCompiler_N) __oob($t101);
$t102 = $l5; $t103 = (ord($__astroCompiler_M[$t101])) | 8; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
} while (false);
do {
$t104 = ($l10 === 0);
if ($t104) { break 1; }
$t105 = C11395::f11395(($l2 + 180) & 0xFFFFFFFF, 1221680);
$l5 = $t105;
$t106 = $l5; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$t107 = $l5; $t108 = (ord($__astroCompiler_M[$t106])) | 16; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$__astroCompiler_M[$t107] = chr($t108 & 255);
} while (false);
do {
do {
$t109 = ($l13 === 0);
if ($t109) { break 1; }
C3077::f3077(($l2 + 180) & 0xFFFFFFFF, $l15);
C11382::f11382(($l2 + 180) & 0xFFFFFFFF, $l13, $l14);
break 2;
} while (false);
C11817::f11817(($l2 + 8) & 0xFFFFFFFF, 129, ($l2 + 52) & 0xFFFFFFFF, 128);
$t110 = $l2 + 8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$t111 = ((unpack('V', $__astroCompiler_M, $t110)[1]) !== 1);
if ($t111) { break 1; }
C3077::f3077(($l2 + 180) & 0xFFFFFFFF, 0);
} while (false);
$t112 = $l2 + 188; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 8; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 180; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
break 3;
} while (false);
$t118 = $l0 + 4; $t119 = 6; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255);
} while (false);
$t120 = $l0; $t121 = 4294967294; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
