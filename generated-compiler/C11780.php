<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11780 {
public static function f11780($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = $l9 & 1;
if ($t3) { break 2; }
do {
do {
$t4 = ($l2 < $l8);
if ($t4) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l9 = ($l1 + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$l10 = ($l2 - $l8) & 0xFFFFFFFF;
$t5 = ($l10 > 7);
if ($t5) { break 1; }
$t6 = ($l2 !== $l8);
if ($t6) { break 2; }
$l8 = $l2;
break 8;
} while (false);
$l0 = (($l9 + 3) & 0xFFFFFFFF) & 4294967292;
$t7 = ($l0 === $l9);
if ($t7) { break 2; }
$l0 = ($l0 - $l9) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = (($l9 + $l11) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 10);
if ($t9) { break 6; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t10 = ($l0 !== $l11);
if ($t10) { continue 1; }
break;
}
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t11 = ($l0 > $l12);
if ($t11) { break 4; }
break 3;
} while (false);
$l11 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t12 = (($l9 + $l11) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 10);
if ($t13) { break 5; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t14 = ($l10 !== $l11);
if ($t14) { continue 1; }
break;
}
$l8 = $l2;
break 6;
} while (false);
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$l0 = 0;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l11 = ($l9 + $l0) & 0xFFFFFFFF;
$t15 = $l11; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l13 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = (($l11 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ((((((16843008 - ($l13 ^ 168430090)) & 0xFFFFFFFF) | $l13) & (((16843008 - ($l11 ^ 168430090)) & 0xFFFFFFFF) | $l11)) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t18 = ($l0 <= $l12);
if ($t18) { continue 1; }
break;
}
} while (false);
do {
$t19 = ($l10 !== $l0);
if ($t19) { break 1; }
$l8 = $l2;
break 4;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t20 = (($l9 + $l0) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) !== 10);
if ($t21) { break 1; }
$l11 = $l0;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t22 = ($l10 !== $l0);
if ($t22) { continue 1; }
break;
}
$l8 = $l2;
break 3;
} while (false);
$l0 = ($l11 + $l8) & 0xFFFFFFFF;
$l8 = ($l0 + 1) & 0xFFFFFFFF;
do {
$t23 = ($l0 >= $l2);
if ($t23) { break 1; }
$t24 = (($l9 + $l11) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 10);
if ($t25) { break 1; }
$l9 = 0;
$l10 = $l8;
$l0 = $l8;
break 4;
} while (false);
$t26 = ($l8 <= $l2);
if ($t26) { continue 1; }
break;
}
} while (false);
$t27 = ($l2 === $l7);
if ($t27) { break 3; }
$l9 = 1;
$l10 = $l7;
$l0 = $l2;
} while (false);
do {
do {
$t28 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 0);
if ($t29) { break 1; }
$t30 = $l3 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = (__indirect(unpack('V', $__astroCompiler_M, $t30)[1], 'I32,I32,I32->I32'))($l4, 1279797, 4);
$t32 = $t31;
if ($t32) { break 2; }
} while (false);
$l13 = ($l0 - $l7) & 0xFFFFFFFF;
$l11 = 0;
do {
$t33 = ($l0 === $l7);
if ($t33) { break 1; }
$t34 = (((($l1 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$l11 = (int)(((ord($__astroCompiler_M[$t34])) === 10));
} while (false);
$l0 = ($l1 + $l7) & 0xFFFFFFFF;
$t35 = $l5; $t36 = $l11; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$l7 = $l10;
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = (__indirect(unpack('V', $__astroCompiler_M, $t37)[1], 'I32,I32,I32->I32'))($l4, $l0, $l13);
$t39 = ($t38 === 0);
if ($t39) { continue 2; }
} while (false);
break;
}
$l6 = 1;
} while (false);
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
