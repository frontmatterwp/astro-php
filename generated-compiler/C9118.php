<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9118 {
public static function f9118($l0, $l1) {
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
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (((int)(($l3 !== 4294967295))) === ((int)(($l4 === 4294967295))));
if ($t2) { break 1; }
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = ($l3 !== $l4);
if ($t4) { break 2; }
do {
$t5 = $l3;
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 3; }
} while (false);
$t9 = C10947::f10947(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
$t11 = $l0 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 28; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ($l3 !== (unpack('V', $__astroCompiler_M, $t12)[1]));
if ($t13) { break 2; }
$t14 = $l0 + 24; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C10992::f10992(unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1], $l3);
$l2 = $t16;
break 2;
} while (false);
$t17 = C11129::f11129(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l2 = $t17;
} while (false);
return $l2 ^ 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
