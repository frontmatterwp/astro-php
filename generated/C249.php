<?php
namespace AstroPHP\Internal\Generated;
final class C249 {
public static function f249($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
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
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = ($l1 < 4);
if ($t1) { break 1; }
$t2 = ($l1 < 9);
if ($t2) { break 2; }
$t3 = $l0 + 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
do {
$t4 = ($l1 < 17);
if ($t4) { break 1; }
$t5 = $l0 + 2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l3 = ord($__astroPHP_M[$t5]);
$t6 = $l0; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
$t7 = $l0 + 3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = ord($__astroPHP_M[$t7]);
$l10 = __divu($l1, 3);
$l11 = ($l10 + 1) & 0xFFFFFFFF;
$t8 = ($l11 >= $l1);
if ($t8) { break 4; }
$l12 = ($l10 + 2) & 0xFFFFFFFF;
$t9 = ($l12 >= $l1);
if ($t9) { break 5; }
$l13 = ($l10 + 3) & 0xFFFFFFFF;
$t10 = ($l13 >= $l1);
if ($t10) { break 6; }
$t11 = (($l0 + $l11) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l6 = ord($__astroPHP_M[$t11]);
$t12 = (($l0 + $l10) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l7 = ord($__astroPHP_M[$t12]);
$t13 = (($l0 + $l12) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l8 = ord($__astroPHP_M[$t13]);
$t14 = (($l0 + $l13) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l9 = ord($__astroPHP_M[$t14]);
$l10 = __divu((($l1 << (1 & 31)) & 0xFFFFFFFF), 3);
$t15 = ($l10 >= $l1);
if ($t15) { break 7; }
$l11 = ($l10 + 1) & 0xFFFFFFFF;
$t16 = ($l11 >= $l1);
if ($t16) { break 8; }
$l12 = ($l10 + 2) & 0xFFFFFFFF;
$t17 = ($l12 >= $l1);
if ($t17) { break 9; }
$l13 = ($l10 + 3) & 0xFFFFFFFF;
$t18 = ($l13 >= $l1);
if ($t18) { break 10; }
$t19 = (($l0 + $l11) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (($l0 + $l10) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (($l0 + $l12) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = (($l0 + $l13) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = __mul64((((((((ord($__astroPHP_M[$t19])) << (8 & 63)) | (ord($__astroPHP_M[$t20]))) | ((ord($__astroPHP_M[$t21])) << (16 & 63))) | ((ord($__astroPHP_M[$t22])) << (24 & 63))) ^ (unpack('V', $__astroPHP_M, $t23)[1])) ^ 2246822507), (((((($l2 << (8 & 63)) | $l4) | ($l3 << (16 & 63))) | ($l5 << (24 & 63))) ^ (((($l6 << (8 & 63)) | $l7) | ($l8 << (16 & 63))) | ($l9 << (24 & 63)))) ^ 2654435769));
$s0 = (((__shru64($l2, 32)) ^ $l2) & 0xFFFFFFFF);
return $s0;
} while (false);
$l10 = $l1 >> (1 & 31);
$l11 = ($l10 + 1) & 0xFFFFFFFF;
$t24 = ($l11 >= $l1);
if ($t24) { break 10; }
$t25 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l0; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 3; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l1 = ($l0 + $l10) & 0xFFFFFFFF;
$t29 = (($l1 + 4294967294) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$t30 = $l1; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (($l0 + $l11) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l2 = __mul64(((unpack('V', $__astroPHP_M, $t25)[1]) ^ 2246822507), (((((($l2 << (8 & 63)) | (ord($__astroPHP_M[$t26]))) | ((ord($__astroPHP_M[$t27])) << (16 & 63))) | ((ord($__astroPHP_M[$t28])) << (24 & 63))) ^ ((((ord($__astroPHP_M[$t29]) | (ord($__astroPHP_M[$t29 + 1]) << 8))) | ((ord($__astroPHP_M[$t30])) << (16 & 63))) | ((ord($__astroPHP_M[$t31])) << (24 & 63)))) ^ 2654435769));
$s0 = (((__shru64($l2, 32)) ^ $l2) & 0xFFFFFFFF);
return $s0;
} while (false);
$t32 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = $l0; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l1 = ((((ord($__astroPHP_M[$t32])) << (8 & 31)) & 0xFFFFFFFF) | (((ord($__astroPHP_M[$t33])) << (16 & 31)) & 0xFFFFFFFF)) | (ord($__astroPHP_M[$t34]));
$l2 = __mul64((($l1 ^ 2246822507)), (($l1 ^ 2654435769)));
$s0 = (((__shru64($l2, 32)) ^ $l2) & 0xFFFFFFFF);
return $s0;
} while (false);
$t35 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l0; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = __mul64(((unpack('V', $__astroPHP_M, $t35)[1]) ^ 2246822507), ((unpack('V', $__astroPHP_M, $t36)[1]) ^ 2654435769));
$s0 = (((__shru64($l2, 32)) ^ $l2) & 0xFFFFFFFF);
return $s0;
} while (false);
C1881::f1881($l11, $l1, 1094336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l12, $l1, 1094352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l13, $l1, 1094368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l10, $l1, 1094320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l11, $l1, 1094336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l12, $l1, 1094352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l13, $l1, 1094368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881(9, 9, 1094368);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
