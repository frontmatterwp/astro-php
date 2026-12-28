<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11097 {
public static function f11097($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ((__s32($l3) > __s32(50))) ? (($l3 + 4294967245) & 0xFFFFFFFF) : 2;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 !== (((__s32($l3) > __s32(50))) ? (($l3 + 4294967245) & 0xFFFFFFFF) : 2));
if ($t2) { break 1; }
$l2 = 1;
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 2; } else { break 3; }
} while (false);
$t4 = C10103::f10103(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$l2 = 0;
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t5])) !== (ord($__astroCompiler_M[$t6])));
if ($t7) { break 1; }
$t8 = C11012::f11012($l0, $l1);
$l2 = $t8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
