<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11201 {
public static function f11201($l0, $l1) {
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
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = (($l0 > 1)) ? (($l0 + 4294967294) & 0xFFFFFFFF) : 1;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 !== ((($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 1));
if ($t4) { break 1; }
do {
do {
do {
$t5 = $l4;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
$t6 = C10216::f10216($l3, $l0);
$t7 = $t6;
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t8])) !== (ord($__astroCompiler_M[$t9])));
if ($t10) { break 2; }
} while (false);
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$l4 = (($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 1;
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l4 !== ((($l1 > 1)) ? (($l1 + 4294967294) & 0xFFFFFFFF) : 1));
if ($t13) { break 1; }
$l2 = 1;
do {
do {
$t14 = $l4;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 1; } elseif ($t14 === 2) { break 2; } else { break 3; }
} while (false);
$t15 = C10216::f10216(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$s0 = $t15;
return $s0;
} while (false);
$t16 = $l3 + 12; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l2 = (int)(((ord($__astroCompiler_M[$t16])) === (ord($__astroCompiler_M[$t17]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
