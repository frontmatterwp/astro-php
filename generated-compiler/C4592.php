<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4592 {
public static function f4592($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 544; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = C3647::f3647(($l2 + 8) & 0xFFFFFFFF, 1117468);
$t4 = $t3;
if ($t4) { break 1; }
$l7 = 0;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C3674::f3674($l6, $l5, $l4, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$l5 = $t7;
break 2;
} while (false);
$l7 = 2;
$t8 = C4088::f4088($l6, $l5, $l4);
$l5 = $t8;
} while (false);
$l2 = 0;
$l4 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t9 = C3601::f3601($l0, 101);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 312; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = ($l2 === 0);
if ($t13) { break 3; }
$t14 = $l3 + 20; $t15 = $l8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 16; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 8; $t19 = $l9; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l0 + 544; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 548; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C4535::f4535(unpack('V', $__astroCompiler_M, $t20)[1], $l1, unpack('V', $__astroCompiler_M, $t21)[1], $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 5;
} while (false);
do {
$t23 = ($l2 === 0);
if ($t23) { break 1; }
$t24 = $l3 + 20; $t25 = $l8; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 16; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 8; $t29 = $l9; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l0 + 544; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C4535::f4535(unpack('V', $__astroCompiler_M, $t30)[1], $l1, $l4, $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l5 = $t31;
$l7 = 1;
} while (false);
C4590::f4590(($l3 + 8) & 0xFFFFFFFF, $l0);
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = C3508::f3508($l2, unpack('V', $__astroCompiler_M, $t33)[1], 45);
$t35 = $t34;
if ($t35) { break 3; }
$t36 = $l0 + 548; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l3 + 20; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('P', $__astroCompiler_M, $t37)[1];
$t38 = $l3 + 8; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('P', $__astroCompiler_M, $t38)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = C3515::f3515($l0);
$l0 = $t39;
break 2;
} while (false);
$t40 = $l3 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = C4596::f4596(unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
$t43 = C3539::f3539($l0, $t42);
$l0 = $t43;
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
