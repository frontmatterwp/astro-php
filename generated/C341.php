<?php
namespace AstroPHP\Internal\Generated;
final class C341 {
public static function f341($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
C332::f332(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 !== 4);
if ($t2) { break 1; }
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1953721967);
if ($t4) { break 1; }
$l3 = 10;
break 3;
} while (false);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1936941420);
if ($t6) { break 1; }
$l3 = 9;
break 2;
} while (false);
do {
$t7 = ($l2 !== 7);
if ($t7) { break 1; }
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (($l0 + 3) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) ^ 1769238127) | ((unpack('V', $__astroPHP_M, $t9)[1]) ^ 1702194793);
if ($t10) { break 1; }
$l3 = 11;
break 2;
} while (false);
do {
$t11 = ($l2 !== 4);
if ($t11) { break 1; }
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) !== 1751348321);
if ($t13) { break 1; }
$l3 = 8;
break 2;
} while (false);
$l3 = 4;
do {
do {
$t14 = ($l2 + 4294967293) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 3; } elseif ($t14 === 3) { break 3; } elseif ($t14 === 4) { break 3; } elseif ($t14 === 5) { break 3; } elseif ($t14 === 6) { break 3; } elseif ($t14 === 7) { break 2; } else { break 3; }
} while (false);
$t15 = $l0; if ($t15 < 0 || $t15 + 2 > $__astroPHP_N) __oob($t15);
$t16 = (($l0 + 2) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l3 = (((((ord($__astroPHP_M[$t15]) | (ord($__astroPHP_M[$t15 + 1]) << 8))) ^ 29537) | ((ord($__astroPHP_M[$t16])) ^ 101)) & 65535) ? 4 : 7;
break 2;
} while (false);
$t17 = C1937::f1937($l0, 1079299, $l2);
$l3 = ($t17) ? 4 : 55;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
