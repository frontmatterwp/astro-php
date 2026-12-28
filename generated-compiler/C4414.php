<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4414 {
public static function f4414($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l0, 109);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l8 = unpack('P', $__astroCompiler_M, $t1)[1];
do {
do {
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('P', $__astroCompiler_M, $t2)[1];
$l2 = (($l9 & 0xFFFFFFFF)) & 255;
$t3 = ($l2 === 52);
if ($t3) { break 1; }
$t4 = ($l2 !== 38);
if ($t4) { break 2; }
} while (false);
$t5 = (($l9 & 65536) === 0);
if ($t5) { break 2; }
} while (false);
$t6 = C4431::f4431(($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $t6);
} while (false);
C3999::f3999(($l1 + 16) & 0xFFFFFFFF, $l0);
$t7 = $l0 + 288; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l2 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
C3604::f3604($l0);
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = C3675::f3675($l4, $l2);
$l6 = $t11;
$t12 = $l1 + 48; $t13 = 4294967295; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 44; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 40; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 36; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 32; $t21 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 28; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C3552::f3552($l0, 99);
do {
do {
do {
$t24 = $l0 + 296; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 109);
if ($t25) { break 1; }
C3583::f3583(($l1 + 8) & 0xFFFFFFFF, $l0);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l4 = ord($__astroCompiler_M[$t27]);
break 2;
} while (false);
C4432::f4432(($l1 + 52) & 0xFFFFFFFF, $l0);
do {
do {
$t28 = $l0 + 544; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l5 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l5 + 8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l4 + 16; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l2 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l2 < 28);
if ($t31) { break 1; }
$l2 = (($l2 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t32 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ($l2 < (unpack('V', $__astroCompiler_M, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l4 + 16; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = C7214::f7214($l5, 4, 28);
$l2 = $t36;
$t37 = ($l2 === 0);
if ($t37) { break 3; }
} while (false);
$t38 = $l1 + 76; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l2 + 24; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 68; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l2 + 16; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l1 + 60; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l2 + 8; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l1 + 52; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l2; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$l4 = 23;
} while (false);
$t50 = $l0 + 544; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 548; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = unpack('V', $__astroCompiler_M, $t50)[1];
$t53 = unpack('V', $__astroCompiler_M, $t51)[1];
$t54 = C3678::f3678($l0, ($l1 + 28) & 0xFFFFFFFF);
$t55 = C4319::f4319($t52, $l3, $t53, 0, 64, $t54, $l4, $l2, 0, 0, 0);
$l5 = $t55;
do {
do {
$t56 = $l0 + 544; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l4 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l4 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l3 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l3 + 16; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l2 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l2 < 8);
if ($t59) { break 1; }
$l2 = (($l2 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t60 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ($l2 < (unpack('V', $__astroCompiler_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = $l3 + 16; $t63 = $l2; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
$t64 = C7214::f7214($l4, 4, 8);
$l2 = $t64;
$t65 = ($l2 === 0);
if ($t65) { break 2; }
} while (false);
$t66 = $l2 + 4; $t67 = $l5; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 64; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 56; $t73 = 4294967297; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l1 + 52; $t75 = $l2; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = C3601::f3601($l0, 100);
C3552::f3552($l0, 132);
$t77 = $l0 + 544; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 548; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = C2775::f2775(unpack('V', $__astroCompiler_M, $t77)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__astroCompiler_M, $t78)[1], ($l1 + 52) & 0xFFFFFFFF);
$l0 = $t79;
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
