<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11788 {
public static function f11788($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = (__s32($l3) < __s32(0));
if ($t3) { break 1; }
$l1 = -1;
$t4 = ($l3 > 18);
if ($t4) { break 1; }
do {
do {
$t5 = $l3;
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t6 = ($l3 !== 1);
if ($t6) { break 1; }
$l4 = 0;
$l1 = 0;
break 2;
} while (false);
$l5 = $l3 & 1;
$l6 = $l3 & 30;
$l7 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = __mul64($l1, 10);
do {
$l4 = $l7;
$t7 = ($l4 >= $l2);
if ($t7) { break 1; }
$t8 = (((($l0 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l1 = __add64($l1, (ord($__astroCompiler_M[$t8])));
} while (false);
$l1 = __mul64($l1, 10);
do {
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t9 = ($l7 >= $l2);
if ($t9) { break 1; }
$t10 = (((($l0 + $l4) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l1 = __add64($l1, (ord($__astroCompiler_M[$t10])));
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t11 = ($l7 !== $l6);
if ($t11) { continue 1; }
break;
}
$t12 = ($l5 === 0);
if ($t12) { break 2; }
$l4 = ($l4 + 2) & 0xFFFFFFFF;
} while (false);
$l1 = __mul64($l1, 10);
$t13 = ($l4 >= $l2);
if ($t13) { break 1; }
$t14 = (((($l0 + 8) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l1 = __add64($l1, (ord($__astroCompiler_M[$t14])));
} while (false);
$t15 = ($l3 >= $l2);
if ($t15) { break 1; }
$l7 = ($l0 + $l3) & 0xFFFFFFFF;
$t16 = $l7 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l4 = ord($__astroCompiler_M[$t16]);
do {
do {
do {
$t17 = ((($l3 + 1) & 0xFFFFFFFF) !== $l2);
if ($t17) { break 1; }
$t18 = (($l4 & 255) === 5);
if ($t18) { break 2; }
} while (false);
$t19 = (($l4 & 255) > 4);
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = $l0 + 776; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ord($__astroCompiler_M[$t20]);
if ($t21) { break 1; }
$t22 = ($l3 === 0);
if ($t22) { break 2; }
$t23 = (((($l7 + 8) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = (((ord($__astroCompiler_M[$t23])) & 1) === 0);
if ($t24) { break 2; }
} while (false);
$l1 = __add64($l1, 1);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
