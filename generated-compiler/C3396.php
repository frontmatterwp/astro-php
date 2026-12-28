<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3396 {
public static function f3396($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$t0 = C3405::f3405($l0, $l1);
$l0 = $t0;
return ($l0 << (32 & 63)) | (($l0 ^ (__rotl32($l1, 16))));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
