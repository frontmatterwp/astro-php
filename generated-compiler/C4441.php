<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4441 {
public static function f4441($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4249::f4249(($l4 + 20) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$t1 = $l4 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 20; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
$t3 = C3601::f3601($l1, 126);
$l8 = $t3;
do {
do {
do {
do {
$t4 = $l1 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) + 4294967189) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 1; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$t6 = C4185::f4185($l1);
$l9 = $t6;
C4423::f4423($l1);
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$l10 = (ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8));
$t8 = $l1 + 548; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l11 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
do {
$t9 = $l1 + 544; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l12 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l12 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l1 < 28);
if ($t12) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l1 < (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l3 + 16; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$t17 = C7214::f7214($l12, 4, 28);
$l1 = $t17;
$t18 = ($l1 === 0);
if ($t18) { break 3; }
} while (false);
$t19 = $l1 + 25; $t20 = $l8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 24; $t22 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 20; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 16; $t26 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 12; $t28 = $l6; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 8; $t30 = $l7; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255);
$t31 = $l1 + 4; $t32 = $l11; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1; $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l3 = 1;
$t35 = $l1 + 26; $t36 = ($l10 >> (5 & 31)) & 1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
break 3;
} while (false);
do {
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = (((ord($__astroCompiler_M[$t37])) & 32) === 0);
if ($t38) { break 1; }
C3910::f3910($l1, $l3, 61407, 0);
} while (false);
C4199::f4199(($l4 + 8) & 0xFFFFFFFF, $l1);
$t39 = $l4 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l10 = unpack('V', $__astroCompiler_M, $t39)[1];
C4202::f4202(($l4 + 32) & 0xFFFFFFFF, $l1, 3, 3);
$t40 = $l4 + 60; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l11 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = C4204::f4204($l1);
$l12 = $t41;
C4423::f4423($l1);
$t42 = $l1 + 548; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l13 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l1 + 544; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l9 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = C4424::f4424(($l4 + 32) & 0xFFFFFFFF, $l9);
$l14 = $t44;
do {
do {
$t45 = $l9 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = ($l1 < 44);
if ($t47) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t48 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ($l1 < (unpack('V', $__astroCompiler_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l3 + 16; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 2;
} while (false);
$t52 = C7214::f7214($l9, 4, 44);
$l1 = $t52;
$t53 = ($l1 === 0);
if ($t53) { break 2; }
} while (false);
$t54 = $l1 + 42; $t55 = 0; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 41; $t57 = $l8; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1 + 40; $t59 = $l5; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 32; $t61 = 4294967295; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l1 + 28; $t63 = $l12; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l1 + 24; $t65 = $l11; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 20; $t67 = $l14; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 16; $t69 = $l10; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 12; $t71 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 8; $t73 = $l7; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = $l1 + 4; $t75 = $l13; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1; $t77 = $l2; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l3 = 4;
break 2;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 4; $t79 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = $l3; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
