<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11784 {
public static function f11784($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
do {
$t0 = ($l1 >= 1280);
if ($t0) { break 1; }
$l2 = $l1 >> (5 & 31);
do {
do {
do {
$t1 = $l0 + 160; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l5 = ((((($l3 << (2 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l6 = ((((((($l3 + $l2) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l3 = (int)(($l3 < 41));
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = ($l3 === 0);
if ($t3) { break 3; }
$l7 = ($l2 + $l4) & 0xFFFFFFFF;
$t4 = ($l7 >= 40);
if ($t4) { break 4; }
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l6; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t8 = ($l4 !== 4294967295);
if ($t8) { continue 1; }
break;
}
} while (false);
$l5 = $l1 & 31;
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t10 = ($l4 === 0);
if ($t10) { break 1; }
__fill($__astroCompiler_M, $l0, 0, $l4);
} while (false);
$t11 = $l0 + 160; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l7 = unpack('V', $__astroCompiler_M, $t11)[1];
$l4 = ($l7 + $l2) & 0xFFFFFFFF;
do {
$t12 = $l5;
if ($t12) { break 1; }
$t13 = $l0 + 160; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$s0 = $l0;
return $s0;
} while (false);
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t15 = ($l6 > 39);
if ($t15) { break 4; }
$l8 = $l4;
$t16 = (($l0 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = (32 - $l5) & 0xFFFFFFFF;
$l3 = (unpack('V', $__astroCompiler_M, $t16)[1]) >> ($l6 & 31);
$t17 = ($l3 === 0);
if ($t17) { break 5; }
do {
$t18 = ($l4 > 39);
if ($t18) { break 1; }
$t19 = (($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
break 6;
} while (false);
C11779::f11779($l4, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l4, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l7, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1257976, 29, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l6, 40, 1257960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l9 = ($l2 + 1) & 0xFFFFFFFF;
$t21 = ($l9 >= $l4);
if ($t21) { break 1; }
do {
do {
$t22 = (($l7 & 1) === 0);
if ($t22) { break 1; }
$l3 = $l4;
break 2;
} while (false);
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l0 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = (((($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l1; $t26 = ((unpack('V', $__astroCompiler_M, $t23)[1]) >> ($l6 & 31)) | (((unpack('V', $__astroCompiler_M, $t24)[1]) << ($l5 & 31)) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$t27 = ($l7 === 2);
if ($t27) { break 1; }
$l4 = ((((($l3 << (2 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l4 + 8) & 0xFFFFFFFF;
$l1 = ($l4 + 4) & 0xFFFFFFFF;
$t28 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l10 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l7; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l7; $t31 = ($l10 >> ($l6 & 31)) | (((unpack('V', $__astroCompiler_M, $t29)[1]) << ($l5 & 31)) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1; $t34 = ((unpack('V', $__astroCompiler_M, $t32)[1]) >> ($l6 & 31)) | (($l10 << ($l5 & 31)) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t35 = ($l9 < $l3);
if ($t35) { continue 1; }
break;
}
} while (false);
$l4 = ($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t36 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4; $t38 = ((unpack('V', $__astroCompiler_M, $t36)[1]) << ($l5 & 31)) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 160; $t40 = $l8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
