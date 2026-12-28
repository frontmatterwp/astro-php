<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9238 {
public static function f9238($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 28; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 24; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = $l4;
$l8 = $l5;
do {
$t4 = ($l5 !== 4294967295);
if ($t4) { break 1; }
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
C7513::f7513(($l6 + 16) & 0xFFFFFFFF, ($l6 + 35) & 0xFFFFFFFF, 29, $l7, $l8);
$l9 = 1;
do {
do {
$t7 = $l6 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$l10 = ($l7) ? $l7 : 1198568;
$t8 = $l6 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = ($l7) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : 1;
$t9 = C716::f716($l10, $l7, 1217665, 6);
$t10 = $t9;
if ($t10) { break 1; }
do {
do {
$t11 = C716::f716($l10, $l7, 1217671, 5);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l9 = 0;
break 2;
} while (false);
do {
$t13 = C716::f716($l10, $l7, 1217676, 10);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$l9 = 2;
break 2;
} while (false);
do {
$t15 = C716::f716($l10, $l7, 1217686, 12);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$l9 = 3;
break 2;
} while (false);
do {
$t17 = C716::f716($l10, $l7, 1217698, 15);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$l9 = 4;
break 2;
} while (false);
do {
$t19 = C716::f716($l10, $l7, 1217713, 11);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$l9 = 5;
break 2;
} while (false);
do {
$t21 = C716::f716($l10, $l7, 1217724, 11);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$l9 = 6;
break 2;
} while (false);
do {
$t23 = C716::f716($l10, $l7, 1217735, 3);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$l9 = 14;
break 2;
} while (false);
do {
$t25 = C716::f716($l10, $l7, 1217738, 10);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$l9 = 15;
break 2;
} while (false);
$l9 = 7;
$l8 = 1;
$t27 = C716::f716($l10, $l7, 1217748, 9);
$t28 = $t27;
if ($t28) { break 2; }
do {
$t29 = C716::f716($l10, $l7, 1217757, 14);
$t30 = $t29;
if ($t30) { break 1; }
$l9 = 8;
$t31 = C716::f716($l10, $l7, 1217771, 11);
$t32 = $t31;
if ($t32) { break 3; }
do {
$t33 = C716::f716($l10, $l7, 1217782, 25);
$t34 = $t33;
if ($t34) { break 1; }
$t35 = C716::f716($l10, $l7, 1217807, 16);
$t36 = $t35;
if ($t36) { break 2; }
$t37 = C716::f716($l10, $l7, 1217823, 21);
$t38 = $t37;
if ($t38) { break 2; }
do {
$t39 = C716::f716($l10, $l7, 1203252, 6);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$l9 = 10;
break 4;
} while (false);
$l9 = 11;
$t41 = C716::f716($l10, $l7, 1217844, 8);
$t42 = $t41;
if ($t42) { break 4; }
$t43 = C716::f716($l10, $l7, 1217852, 16);
$t44 = $t43;
if ($t44) { break 1; }
$l9 = 12;
$t45 = C716::f716($l10, $l7, 1217868, 20);
$t46 = $t45;
if ($t46) { break 4; }
$t47 = C716::f716($l10, $l7, 1217888, 26);
$t48 = $t47;
if ($t48) { break 1; }
do {
$t49 = C716::f716($l10, $l7, 1217914, 10);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$l8 = 8;
break 5;
} while (false);
$l9 = 13;
do {
$t51 = C716::f716($l10, $l7, 1217924, 17);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$l8 = 0;
break 5;
} while (false);
$t53 = C716::f716($l10, $l7, 1217941, 24);
$t54 = $t53;
if ($t54) { break 4; }
$t55 = C716::f716($l10, $l7, 1217965, 23);
$t56 = $t55;
if ($t56) { break 1; }
do {
$t57 = C716::f716($l10, $l7, 1217988, 29);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$l8 = 3;
break 5;
} while (false);
$t59 = C716::f716($l10, $l7, 1218017, 23);
$t60 = $t59;
if ($t60) { break 2; }
do {
$t61 = C716::f716($l10, $l7, 1218040, 24);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$l8 = 5;
break 5;
} while (false);
do {
$t63 = C716::f716($l10, $l7, 1218064, 15);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$l8 = 6;
break 5;
} while (false);
do {
$t65 = C716::f716($l10, $l7, 1218079, 11);
$t66 = ($t65 === 0);
if ($t66) { break 1; }
$l9 = 24;
break 4;
} while (false);
do {
$t67 = C716::f716($l10, $l7, 1218090, 9);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
$l9 = 25;
break 4;
} while (false);
do {
$t69 = C716::f716($l10, $l7, 1217135, 15);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$l9 = 18;
break 4;
} while (false);
do {
$t71 = C716::f716($l10, $l7, 1208060, 13);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$l9 = 26;
break 4;
} while (false);
do {
$t73 = C716::f716($l10, $l7, 1208073, 14);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$l9 = 27;
break 4;
} while (false);
$l7 = $l4;
$l8 = $l5;
do {
$t75 = ($l5 !== 4294967295);
if ($t75) { break 1; }
$t76 = $l4 + 8; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l8 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l4 + 4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l7 = unpack('V', $__astroCompiler_M, $t77)[1];
} while (false);
do {
$t78 = C7387::f7387($l7, $l8, 45);
$t79 = $t78;
if ($t79) { break 1; }
$t80 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l7 = unpack('V', $__astroCompiler_M, $t80)[1];
C7514::f7514(($l6 + 8) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t81 = $l6 + 100; $t82 = 11; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l6 + 8; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l6 + 104; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
C9025::f9025(($l6 + 64) & 0xFFFFFFFF, ($l6 + 100) & 0xFFFFFFFF);
$t86 = $l6 + 96; $t87 = $l3; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l6 + 92; $t89 = $l2; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$__astroCompiler_M[$t88] = chr($t89 & 255); $__astroCompiler_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroCompiler_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroCompiler_M[$t88 + 3] = chr(($t89 >> 24) & 255);
C8970::f8970($l7, ($l6 + 64) & 0xFFFFFFFF);
} while (false);
C9217::f9217($l6, $l4, $l5);
$t90 = $l6; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 8; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l0 + 4; $t94 = 28; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l0; $t96 = 4294967294; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 5;
} while (false);
$l8 = 2;
break 3;
} while (false);
$l8 = 4;
break 2;
} while (false);
} while (false);
$t97 = $l0 + 5; $t98 = $l8; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
$t99 = $l0 + 4; $t100 = $l9; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$t101 = $l0; $t102 = 4294967294; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
C305::f305(($l6 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
