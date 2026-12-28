<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3405 {
public static function f3405($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t1 = ($l1 < 4);
if ($t1) { break 1; }
$t2 = ($l1 < 9);
if ($t2) { break 2; }
$t3 = C3456::f3456($l0, $l1, 0);
$l2 = $t3;
do {
$t4 = ($l1 < 17);
if ($t4) { break 1; }
$t5 = C3456::f3456($l0, $l1, __divu($l1, 3));
$l3 = $t5;
$t6 = C3456::f3456($l0, $l1, __divu((($l1 << (1 & 31)) & 0xFFFFFFFF), 3));
$t7 = C3456::f3456($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64(((($t6 ^ $t7) ^ 2246822507)), ((($l2 ^ $l3) ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t8 = C3456::f3456($l0, $l1, (($l1 >> (1 & 31)) + 4294967294) & 0xFFFFFFFF);
$l3 = $t8;
$t9 = C3456::f3456($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64((($t9 ^ 2246822507)), ((($l2 ^ $l3) ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t10 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = $l0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ((((ord($__astroCompiler_M[$t10])) << (8 & 31)) & 0xFFFFFFFF) | (((ord($__astroCompiler_M[$t11])) << (16 & 31)) & 0xFFFFFFFF)) | (ord($__astroCompiler_M[$t12]));
$l4 = __mul64((($l1 ^ 2246822507)), (($l1 ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t13 = C3456::f3456($l0, $l1, 0);
$l2 = $t13;
$t14 = C3456::f3456($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64((($t14 ^ 2246822507)), (($l2 ^ 2654435769)));
return (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
