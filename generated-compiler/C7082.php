<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7082 {
public static function f7082($l0, $l1) {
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
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l4 = 0;
$l5 = 1;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = ($l2 !== $l6);
if ($t3) { break 1; }
$l6 = $l2;
break 3;
} while (false);
do {
do {
do {
$l7 = ($l3 + $l6) & 0xFFFFFFFF;
$t4 = $l7; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l8 = ord($__astroCompiler_M[$t4]);
$t5 = ($l8 === 226);
if ($t5) { break 1; }
do {
do {
$t6 = ($l8 + 4294967286) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 4; } elseif ($t6 === 2) { break 4; } elseif ($t6 === 3) { break 2; } else { break 4; }
} while (false);
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l4 = (($l6 ^ 4294967295) + $l2) & 0xFFFFFFFF;
break 6;
} while (false);
do {
$l8 = ($l6 + 1) & 0xFFFFFFFF;
$t7 = ($l8 >= $l2);
if ($t7) { break 1; }
$t8 = (($l7 + 1) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l8 = (((((ord($__astroCompiler_M[$t8])) === 10)) ? 2 : 1) + $l6) & 0xFFFFFFFF;
} while (false);
$l5 = ($l3 + $l8) & 0xFFFFFFFF;
$l4 = ($l2 - $l8) & 0xFFFFFFFF;
break 5;
} while (false);
$t9 = (($l7 + 1) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = ((((ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8))) & 65279) === 43136);
if ($t10) { break 2; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l5 = ($l7 + 3) & 0xFFFFFFFF;
$l4 = ((($l2 - $l6) & 0xFFFFFFFF) + 4294967293) & 0xFFFFFFFF;
} while (false);
$t11 = $l1 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$t15 = $l0 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
