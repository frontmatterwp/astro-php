<?php
namespace AstroPHP\Internal\Generated;
final class C880 {
public static function f880($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l0 = $l0;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l0 = $l0;
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$l1 = $l1;
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = C1937::f1937(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], $l2);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l2 = ord($__astroPHP_M[$t7]);
do {
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ord($__astroPHP_M[$t8]);
$t9 = ($l3 === 1);
if ($t9) { break 1; }
do {
do {
do {
do {
$t10 = $l3;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 3; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = (($l2 & 255) === 0);
if ($t11) { break 2; }
$s0 = 0;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 2));
return $s0;
} while (false);
do {
$t12 = $l0 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l0 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l2 === (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = 0;
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) !== (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 2; }
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = C1937::f1937(unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1], $l2);
$l3 = (int)(($t22 === 0));
break 2;
} while (false);
$l3 = 0;
$t23 = (($l2 & 255) !== 1);
if ($t23) { break 1; }
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
continue 2;
} while (false);
break;
}
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
