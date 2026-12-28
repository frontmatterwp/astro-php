<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6484 {
public static function f6484($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = $l0 + 96; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 96; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6409::f6409(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = C6288::f6288(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = C6282::f6282(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = C6286::f6286(($l0 + 56) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = C6284::f6284(($l0 + 64) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l0 + 72; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l3 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l1 + 72; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ($l3 !== (unpack('V', $__astroCompiler_M, $t14)[1]));
if ($t15) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t16 = $l0 + 68; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = ((unpack('V', $__astroCompiler_M, $t16)[1]) + 4294967272) & 0xFFFFFFFF;
$t17 = $l1 + 68; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l3 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t18 = ($l4 === 0);
if ($t18) { break 2; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$t19 = C6513::f6513($l5, $l3);
$l6 = $t19;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t20 = $l6;
if ($t20) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l0 + 84; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 84; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C6634::f6634(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = $l0 + 97; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 97; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t25])) !== (ord($__astroCompiler_M[$t26])));
if ($t27) { break 1; }
$t28 = $l0 + 98; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 98; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l2 = (int)(((ord($__astroCompiler_M[$t28])) === (ord($__astroCompiler_M[$t29]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
