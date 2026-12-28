<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11098 {
public static function f11098($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = ((__s32($l2) > __s32(50))) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 4;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l3 !== (((__s32($l2) > __s32(50))) ? (($l2 + 4294967245) & 0xFFFFFFFF) : 4));
if ($t2) { break 1; }
$l2 = 1;
do {
do {
do {
$t3 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 1; } else { break 5; }
} while (false);
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t4])) !== (ord($__astroCompiler_M[$t5])));
if ($t6) { break 3; }
$l2 = 0;
$t7 = C10237::f10237($l0, $l1);
$t8 = ($t7 === 0);
if ($t8) { break 4; }
$t9 = C10237::f10237(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$s0 = $t9;
return $s0;
} while (false);
$l2 = 0;
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t10])) !== (ord($__astroCompiler_M[$t11])));
if ($t12) { break 3; }
$t13 = $l0 + 5; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 5; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$s0 = (int)(((ord($__astroCompiler_M[$t13])) === (ord($__astroCompiler_M[$t14]))));
return $s0;
} while (false);
$t15 = C7497::f7497(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t15;
return $s0;
} while (false);
$l2 = 0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
