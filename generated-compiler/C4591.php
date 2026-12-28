<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4591 {
public static function f4591($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C4590::f4590(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t1 = C3601::f3601($l1, 99);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 101);
if ($t4) { break 2; }
$t5 = $l1 + 312; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = unpack('V', $__astroCompiler_M, $t5)[1];
if ($t6) { break 3; }
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 12; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2 + 8; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l3 === 0);
if ($t13) { break 4; }
do {
$t14 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (((((ord($__astroCompiler_M[$t14])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t15) { break 1; }
$t16 = C3508::f3508($l4, $l3, 45);
$t17 = ($t16 === 0);
if ($t17) { break 6; }
} while (false);
do {
$t18 = C3936::f3936(($l2 + 8) & 0xFFFFFFFF, 1117468);
$t19 = $t18;
if ($t19) { break 1; }
$l5 = 0;
$t20 = C3680::f3680($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t20;
break 7;
} while (false);
$l5 = 4;
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l2 + 28; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l2 + 32; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = C4088::f4088(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1], unpack('V', $__astroCompiler_M, $t23)[1]);
$l1 = $t24;
break 6;
} while (false);
C4590::f4590(($l2 + 8) & 0xFFFFFFFF, $l1);
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C4534::f4534(unpack('V', $__astroCompiler_M, $t25)[1], $l3, unpack('V', $__astroCompiler_M, $t26)[1], ($l2 + 28) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t27;
$l5 = 2;
break 5;
} while (false);
$l5 = 3;
$t28 = C4592::f4592($l1, $l3, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t28;
break 4;
} while (false);
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C6690::f6690($l2, unpack('V', $__astroCompiler_M, $t29)[1]);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l5 = ord($__astroCompiler_M[$t31]);
break 3;
} while (false);
C11779::f11779(0, 0, 1117452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t32 = $l1 + 544; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l2 + 28; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C3674::f3674(unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], $l4, $l3);
$l1 = $t35;
} while (false);
$t36 = $l0; $t37 = $l5; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
