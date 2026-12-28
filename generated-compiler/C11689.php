<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11689 {
public static function f11689($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
do {
$l1 = unpack('q', pack('e', $l0))[1];
$t0 = __ltu64(581272283906047, (__add64($l1, -4606800540372828160)));
if ($t0) { break 1; }
$t1 = 0 + 1244776; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('e', $__astroCompiler_M, $t1)[1];
$l0 = $l0 + (-1.0);
$l4 = unpack('e', pack('q', ((unpack('q', pack('e', $l0))[1]) & -4294967296)))[1];
$l5 = $l3 * $l4;
$l6 = $l0 * $l0;
$t2 = 0 + 1244848; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = 0 + 1244840; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l7 = $l6 * (($l0 * (unpack('e', $__astroCompiler_M, $t2)[1])) + (unpack('e', $__astroCompiler_M, $t3)[1]));
$l8 = $l5 + $l7;
$l9 = $l6 * $l6;
$t4 = 0 + 1244912; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = 0 + 1244904; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = 0 + 1244896; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = 0 + 1244888; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = 0 + 1244880; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = 0 + 1244872; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = 0 + 1244864; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = 0 + 1244856; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = 0 + 1244784; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$s0 = $l8 + (($l9 * (($l9 * (($l6 * (($l0 * (unpack('e', $__astroCompiler_M, $t4)[1])) + (unpack('e', $__astroCompiler_M, $t5)[1]))) + (($l0 * (unpack('e', $__astroCompiler_M, $t6)[1])) + (unpack('e', $__astroCompiler_M, $t7)[1])))) + (($l6 * (($l0 * (unpack('e', $__astroCompiler_M, $t8)[1])) + (unpack('e', $__astroCompiler_M, $t9)[1]))) + (($l0 * (unpack('e', $__astroCompiler_M, $t10)[1])) + (unpack('e', $__astroCompiler_M, $t11)[1]))))) + (((($l0 - $l4) * $l3) + ($l0 * (unpack('e', $__astroCompiler_M, $t12)[1]))) + ($l7 + ($l5 - $l8))));
return $s0;
} while (false);
do {
do {
$l10 = ((__shru64($l1, 48)) & 0xFFFFFFFF);
$t13 = ((($l10 + 4294934544) & 0xFFFFFFFF) > 4294934559);
if ($t13) { break 1; }
do {
$t14 = ($l0 != (0.0));
if ($t14) { break 1; }
$t15 = C11687::f11687(1);
$s0 = $t15;
return $s0;
} while (false);
$t16 = ($l1 === 9218868437227405312);
if ($t16) { break 2; }
do {
do {
$t17 = ($l1 < 0);
if ($t17) { break 1; }
$t18 = (($l10 & 32752) !== 32752);
if ($t18) { break 2; }
} while (false);
$t19 = C11688::f11688($l0);
$s0 = $t19;
return $s0;
} while (false);
$l1 = __add64((unpack('q', pack('e', ($l0 * (4503599627370496.0))))[1]), -234187180623265792);
} while (false);
$l2 = __add64($l1, -4604367669032910848);
$l10 = (((((__shru64($l2, 46)) & 0xFFFFFFFF)) & 63) << (4 & 31)) & 0xFFFFFFFF;
$t20 = $l10 + 1244928; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l3 = (unpack('e', $__astroCompiler_M, $t20)[1]) + ((float)($l2 >> (52 & 63)));
$t21 = 0 + 1244776; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('e', $__astroCompiler_M, $t21)[1];
$t22 = $l10 + 1244920; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l10 + 1245944; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l10 + 1245952; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$l0 = (unpack('e', $__astroCompiler_M, $t22)[1]) * (((unpack('e', pack('q', (__sub64($l1, ($l2 & -4503599627370496)))))[1]) - (unpack('e', $__astroCompiler_M, $t23)[1])) - (unpack('e', $__astroCompiler_M, $t24)[1]));
$l5 = unpack('e', pack('q', ((unpack('q', pack('e', $l0))[1]) & -4294967296)))[1];
$l7 = $l4 * $l5;
$l8 = $l3 + $l7;
$l6 = $l0 * $l0;
$t25 = 0 + 1244832; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = 0 + 1244824; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = 0 + 1244816; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = 0 + 1244808; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = 0 + 1244800; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = 0 + 1244792; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = 0 + 1244784; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l0 = $l8 + (($l6 * ((($l6 * $l6) * (($l0 * (unpack('e', $__astroCompiler_M, $t25)[1])) + (unpack('e', $__astroCompiler_M, $t26)[1]))) + (($l6 * (($l0 * (unpack('e', $__astroCompiler_M, $t27)[1])) + (unpack('e', $__astroCompiler_M, $t28)[1]))) + (($l0 * (unpack('e', $__astroCompiler_M, $t29)[1])) + (unpack('e', $__astroCompiler_M, $t30)[1]))))) + (((($l0 - $l5) * $l4) + ((unpack('e', $__astroCompiler_M, $t31)[1]) * $l0)) + ($l7 + ($l3 - $l8))));
} while (false);
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
