<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4388 {
public static function f4388($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C3552::f3552($l1, 109);
do {
do {
$t1 = C3601::f3601($l1, 65);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t3 = C3601::f3601($l1, 123);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C3601::f3601($l1, 65);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t7 = C3601::f3601($l1, 112);
$t8 = $t7;
if ($t8) { break 1; }
$l4 = 255;
break 2;
} while (false);
$t9 = C3601::f3601($l1, 65);
$l4 = ($t9) ? 2 : 4294967295;
} while (false);
C3552::f3552($l1, 108);
$l5 = 255;
do {
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (((((ord($__astroCompiler_M[$t10])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t11) { break 1; }
C3529::f3529(($l2 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l6 = ord($__astroCompiler_M[$t13]);
break 2;
} while (false);
C4112::f4112(($l2 + 36) & 0xFFFFFFFF, $l1);
C3552::f3552($l1, 25);
C3590::f3590(($l2 + 16) & 0xFFFFFFFF, $l1);
$l7 = 0;
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l9 = ord($__astroCompiler_M[$t15]);
do {
$t16 = C3601::f3601($l1, 50);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
C3590::f3590(($l2 + 8) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l7 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l5 = ord($__astroCompiler_M[$t19]);
} while (false);
C3552::f3552($l1, 131);
$l10 = 255;
$l6 = 255;
do {
do {
do {
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$l11 = ord($__astroCompiler_M[$t20]);
$t21 = ($l11 + 4294967173) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 4; } elseif ($t21 === 2) { break 4; } elseif ($t21 === 3) { break 3; } else { break 1; }
} while (false);
$l6 = 255;
$t22 = ($l11 !== 112);
if ($t22) { break 3; }
C3604::f3604($l1);
C3552::f3552($l1, 126);
$l6 = 2;
break 3;
} while (false);
C3604::f3604($l1);
C3552::f3552($l1, 126);
$l6 = 1;
break 2;
} while (false);
C3604::f3604($l1);
$l6 = 0;
} while (false);
do {
$t23 = C3601::f3601($l1, 99);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
C3590::f3590($l2, $l1);
$t25 = $l2 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l12 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l10 = ord($__astroCompiler_M[$t26]);
} while (false);
C3618::f3618($l1, 134);
C3552::f3552($l1, 132);
$t27 = $l1 + 548; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l13 = unpack('V', $__astroCompiler_M, $t27)[1];
do {
do {
$t28 = $l1 + 544; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l14 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l14 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l11 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l11 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l1 < 72);
if ($t31) { break 1; }
$l1 = (($l1 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t32 = $l11; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ($l1 < (unpack('V', $__astroCompiler_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l11 + 16; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = C7214::f7214($l14, 4, 72);
$l1 = $t36;
$t37 = $l1;
if ($t37) { break 1; }
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = $l1 + 4; $t39 = $l13; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 36; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 8; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l2 + 44; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l1 + 16; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l2 + 52; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l1 + 24; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l2 + 60; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l1 + 32; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 69; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 68; $t57 = $l6; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1 + 60; $t59 = 4294967295; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l1 + 56; $t61 = $l12; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 52; $t63 = $l10; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
$t64 = $l1 + 48; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 44; $t67 = $l5; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = $l1 + 40; $t69 = $l8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 36; $t71 = $l9; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255);
$l6 = 23;
} while (false);
$t72 = $l0; $t73 = $l6; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255);
$t74 = $l0 + 4; $t75 = $l1; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
