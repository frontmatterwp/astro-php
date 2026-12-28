<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7689 {
public static function f7689($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 4; $t3 = 17179869184; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
C8976::f8976(($l3 + 16) & 0xFFFFFFFF, $l1);
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l1 === (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 1; }
$l4 = ($l1 + 12) & 0xFFFFFFFF;
$t7 = $l3 + 16; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 4294967295);
if ($t10) { break 1; }
$t11 = $l3 + 36; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('P', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 40; $t15 = $l7; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$l6 = ($l7 & 0xFFFFFFFF);
$t16 = $l5;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 3; } else { break 6; }
} while (false);
C10529::f10529(($l3 + 16) & 0xFFFFFFFF);
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 4; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t23)[1]), 12);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l1 = unpack('V', $__astroCompiler_M, $t24)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t25 = ($l5 === 0);
if ($t25) { break 5; }
do {
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = unpack('V', $__astroCompiler_M, $t26)[1];
if ($t27) { break 1; }
$t28 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l8 = unpack('g', $__astroCompiler_M, $t28)[1];
$t29 = (($l1 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (unpack('V', $__astroCompiler_M, $t29)[1]); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('g', $__astroCompiler_M, $t30)[1];
$t31 = ((int)(($l8 == $l8))) & ((int)(($l9 == $l9)));
if ($t31) { break 4; }
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = unpack('g', pack('V', $l6))[1];
$t32 = $l3 + 12; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t32)[1]), 12);
$t33 = $l3 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t34 = ($l5 === 0);
if ($t34) { break 4; }
do {
do {
$t35 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) !== 1);
if ($t36) { break 1; }
$t37 = (($l1 + 4) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l9 = unpack('g', $__astroCompiler_M, $t37)[1];
$t38 = ((int)(($l9 == $l9))) & ((int)(($l8 == $l8)));
if ($t38) { break 2; }
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l5 = (int)(($l9 <= $l8));
$t39 = ((((($l9 >= $l8)) ? (($l5) ? 0 : 4294967295) : (($l5) ? 1 : 4294967294)) & 255) === ($l2 & 255));
if ($t39) { break 2; }
break 4;
} while (false);
$l5 = (int)(($l8 >= $l9));
$t40 = ((((($l8 <= $l9)) ? (($l5) ? 0 : 4294967295) : (($l5) ? 1 : 4294967294)) & 255) !== ($l2 & 255));
if ($t40) { break 3; }
} while (false);
C7703::f7703($l1);
$t41 = $l3 + 36; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$l7 = unpack('P', $__astroCompiler_M, $t41)[1];
$t42 = $l3 + 44; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 8; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1; $t46 = $l7; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l3 + 16; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l1 = unpack('V', $__astroCompiler_M, $t47)[1];
continue 3;
} while (false);
C9758::f9758(($l3 + 4) & 0xFFFFFFFF, ($l3 + 36) & 0xFFFFFFFF);
$l1 = $l4;
continue 2;
} while (false);
C7703::f7703(($l3 + 36) & 0xFFFFFFFF);
$l1 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
